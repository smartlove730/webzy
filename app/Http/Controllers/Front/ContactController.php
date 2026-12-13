<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Page;
use App\Models\ContactMessage;
use App\Models\Setting;

/**
 * Presents the contact form and processes submissions. Validated contact
 * messages are stored in the `contact_messages` table and can be viewed
 * by administrators in the CMS.
 */
class ContactController extends Controller
{
    /**
     * Display the contact page and form.
     */
    public function index(): View
    {
        // Fetch the contact page
        $page = Page::where('slug', 'contact-us')->first();
        // Load contact details from settings
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('front.contact', compact('page', 'settings'));
    }

    public function submit(Request $request)
    {
        // Honeypot: bots will auto-fill this hidden field; real users leave it empty
        if ($request->filled('website')) {
            // Silently reject — looks like success to the bot
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'OTP sent successfully']);
            }
            return redirect()->route('contact')->with('show_otp_form', true);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'website' => 'max:0', // honeypot must be empty
            'g-recaptcha-response' => 'nullable|string',
        ]);

        $settings = Setting::pluck('value', 'key')->toArray();
        if (!empty($settings['recaptcha_secret_key'])) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            if (empty($recaptchaResponse)) {
                $errorMsg = 'Please complete the reCAPTCHA verification.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $errorMsg, 'errors' => ['g-recaptcha-response' => [$errorMsg]]], 422);
                }
                return redirect()->back()->withErrors(['g-recaptcha-response' => $errorMsg])->withInput();
            }

            $response = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $settings['recaptcha_secret_key'],
                'response' => $recaptchaResponse,
                'remoteip' => $request->ip(),
            ]);

            if (!$response->json('success')) {
                $errorMsg = 'reCAPTCHA verification failed. Please try again.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $errorMsg, 'errors' => ['g-recaptcha-response' => [$errorMsg]]], 422);
                }
                return redirect()->back()->withErrors(['g-recaptcha-response' => $errorMsg])->withInput();
            }
        }

        // Explicit MX record check
        $domain = substr(strrchr($data['email'], "@"), 1);
        if (!$domain || !checkdnsrr($domain, 'MX')) {
            $errorMsg = 'Please add a correct email.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMsg,
                    'errors'  => ['email' => [$errorMsg]]
                ], 422);
            }
            return redirect()->back()->withErrors(['email' => $errorMsg])->withInput();
        }

        $otp = rand(100000, 999999);
        session(['contact_form_data' => $data, 'contact_otp' => $otp]);

        \Illuminate\Support\Facades\Mail::to($data['email'])->send(new \App\Mail\ContactOtpMail($otp));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'OTP sent successfully']);
        }
        return redirect()->route('contact')->with('show_otp_form', true);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric']);

        if ($request->otp == session('contact_otp')) {
            $data = session('contact_form_data');
            
            \App\Models\ContactMessage::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'subject' => $data['subject'],
                'message' => $data['message'],
            ]);
            
            \Illuminate\Support\Facades\Mail::to('info@webzy.co.in')->send(new \App\Mail\ContactAdminMail($data));
            
            session()->forget(['contact_form_data', 'contact_otp']);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Thank you for contacting us! Your message has been sent successfully.']);
            }
            
            $page = Page::where('slug', 'contact-us')->first();
            $settings = Setting::pluck('value', 'key')->toArray();
            return view('front.contact', [
                'page' => $page,
                'settings' => $settings,
                'status' => 'Thank you for contacting us! Your message has been sent successfully.',
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => false, 'message' => 'Invalid OTP. Please try again.'], 422);
        }

        return redirect()->route('contact')->with('show_otp_form', true)->withErrors(['otp' => 'Invalid OTP. Please try again.']);
    }
}