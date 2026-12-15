<?php

// Research and page intent mapping: docs/seo-research.md. CMS metadata takes precedence except for standalone case studies.
return [
    'url' => 'https://webzy.co.in',
    'pages' => [
        'home' => [
            'title' => 'Web Development Company in India | Webzy',
            'description' => 'Webzy builds custom websites, ecommerce stores and web applications for businesses in India. Explore our web design and development services and discuss your project.',
        ],
        'about-us' => [
            'title' => 'About Webzy | Web Design & Development Agency in India',
            'description' => 'Meet Webzy, a web design and development agency in India. Learn about our approach to custom websites, ecommerce, mobile apps and user experience design.',
        ],
        'services' => [
            'title' => 'Web Design & Development Services in India | Webzy',
            'description' => 'Explore custom web development, ecommerce website development, mobile apps, UI/UX design, CMS development and SEO services from Webzy in India.',
        ],
        'portfolio' => [
            'title' => 'Website Design & Development Portfolio | Webzy',
            'description' => 'Explore Webzy website design and development projects, ecommerce stores and digital products. See our work and discuss a similar project for your business.',
        ],
        'blog' => [
            'title' => 'Web Development, Ecommerce & SEO Blog | Webzy',
            'description' => 'Practical guides to website development costs, ecommerce, Laravel, WordPress, web design and SEO. Plan your next business website with insights from Webzy.',
        ],
        'contact-us' => [
            'title' => 'Contact Webzy | Web Development Company in Mohali',
            'description' => 'Contact Webzy in Mohali to discuss custom website development, ecommerce, mobile apps or a website redesign. Share your requirements and request a project quote.',
        ],
        'faqs' => [
            'title' => 'Website Development FAQs: Cost, Process & Support | Webzy',
            'description' => 'Answers to common questions about website development costs, project timelines, ecommerce, website maintenance and the Webzy design and development process.',
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy | Webzy',
            'description' => 'Read how Webzy collects, uses and protects information submitted through our website, contact forms and newsletter.',
        ],
        'terms-of-service' => [
            'title' => 'Terms of Service | Webzy',
            'description' => 'Read the terms that apply to using the Webzy website and engaging our web development, design and digital services.',
        ],
    ],
    'case_studies' => [
        'postzy-modern-blog-news-platform' => [
            'title' => 'Postzy Social Scheduling: Development Case Study | Webzy',
            'description' => 'See how Webzy built Postzy to help teams plan content, schedule posts and manage social publishing for connected accounts in one workspace.',
        ],
    ],
    'services' => [
        'custom-website-development' => [
            'title' => 'Custom Website Development Services in India | Webzy',
            'description' => 'Build a business website or web application tailored to your goals. Webzy offers custom website development, responsive design and CMS integration in India.',
            'heading' => 'Custom Website Development Services',
            'intro_heading' => 'Plan a website around your business goals',
            'intro' => 'A custom business website should make it easy for visitors to understand your services and take the next step. We plan the page structure, responsive layouts and content management around your audience, whether you need a company website, customer portal or web application.',
            'details_heading' => 'What to include in your website brief',
            'details' => ['The pages, audiences and enquiries your website needs to support.', 'Content editing, forms, account areas and third-party integrations.', 'Mobile usability, search-friendly page structure and launch requirements.'],
            'brief_heading' => 'What to send for a website quote',
            'brief' => 'Tell us what customers should be able to do on the site: call, book, request a quote, or sign in. For a redesign, share your current URL and the pages you want to keep. We can scope the build and plan redirects before anything moves.',
            'guides' => [
                'how-much-does-a-website-cost-in-india-in-2025-a-honest-breakdown' => 'What goes into the cost of a business website?',
                '5-signs-your-business-website-is-costing-you-customers-and-how-to-fix-each-one' => 'Five signs your business website needs a redesign',
            ],
            'cta' => 'Request a website quote',
        ],
        'ecommerce-solutions' => [
            'title' => 'Ecommerce Website Development in India | Webzy',
            'description' => 'Launch an online store with Webzy ecommerce website development in India. Connect product catalogues, payments, inventory and shipping in a mobile-friendly store.',
            'heading' => 'Ecommerce Website Development',
            'intro_heading' => 'Build an online store that is easy to use',
            'intro' => 'Ecommerce website development brings your catalogue, checkout and order management together. We design online stores around how your customers browse and buy, with mobile-friendly product pages and the integrations your business needs to manage orders.',
            'details_heading' => 'Plan your ecommerce store',
            'details' => ['Product categories, variants, stock management and catalogue size.', 'Payment gateway, shipping and order notification requirements.', 'Customer accounts, product discovery and a clear checkout journey.'],
            'brief_heading' => 'What to test before opening your online store',
            'brief' => 'Place a test order on a phone and check what happens after a successful or failed payment. Verify delivery charges, confirmation messages and how stock changes. If you are moving an existing store, include product URLs and catalogue data in the migration brief.',
            'guides' => [
                'how-to-launch-a-successful-e-commerce-website-in-india-the-complete-2025-guide' => 'How to plan an ecommerce launch in India',
            ],
            'cta' => 'Discuss your online store',
        ],
        'mobile-app-development' => [
            'title' => 'Mobile App Development Services in India | Webzy',
            'description' => 'Webzy develops iOS, Android and cross-platform mobile apps in India. Turn your product idea into a usable app with design, development, testing and launch support.',
            'heading' => 'Mobile App Development Services',
            'intro_heading' => 'Choose the right approach for your mobile app',
            'intro' => 'Your audience, device requirements and product roadmap help determine whether native iOS and Android development or a cross-platform app is the right fit. We connect mobile app strategy with interface design, development and testing.',
            'details_heading' => 'Define your first app release',
            'details' => ['The core task users should complete and the devices they use.', 'Accounts, notifications, payments and any existing backend integrations.', 'The features needed at launch and those planned for later releases.'],
        ],
        'uiux-design' => [
            'title' => 'UI/UX Design Services for Websites & Apps | Webzy',
            'description' => 'Make websites and apps easier to use with Webzy UI/UX design services. Explore user research, wireframes, interactive prototypes and interface design.',
            'heading' => 'UI/UX Design Services',
            'intro_heading' => 'Design around the tasks your customers need to complete',
            'intro' => 'UI/UX design connects user needs with your business goals. We work through user journeys, wireframes and prototypes before refining the interface, so the structure and interactions support a clear path from the first visit to the intended action.',
            'details_heading' => 'What a design project can cover',
            'details' => ['Research into your audience and the problems they need to solve.', 'User flows, page layouts and interactive prototypes for key journeys.', 'Responsive interface designs and reusable design components.'],
        ],
        'content-management-systems' => [
            'title' => 'Custom CMS Development Services in India | Webzy',
            'description' => 'Manage pages, products and articles with Webzy CMS development services. Explore custom Laravel CMS and WordPress solutions tailored to your publishing workflow.',
            'heading' => 'Custom CMS Development Services',
            'intro_heading' => 'Keep your team in control of website content',
            'intro' => 'CMS development gives your team a practical way to publish pages, update services and manage articles. We work with Laravel, WordPress and other content platforms to match your editing workflow, content structure and integration requirements.',
            'details_heading' => 'Choose a CMS around your workflow',
            'details' => ['The content types and page layouts your team needs to manage.', 'Editor permissions, publishing responsibilities and media management.', 'SEO fields, integrations and the scope of ongoing maintenance.'],
        ],
        'seo-digital-marketing' => [
            'title' => 'SEO & Digital Marketing Services in India | Webzy',
            'description' => 'Improve your website visibility with Webzy SEO and digital marketing services in India, including keyword research, technical SEO, on-page SEO and content planning.',
            'heading' => 'SEO & Digital Marketing Services',
            'intro_heading' => 'Connect search visibility with useful website content',
            'intro' => 'SEO starts with understanding the searches that matter to your business and making your website easy to discover and use. We combine keyword research, technical SEO and on-page optimisation with content planning for the services you actually offer.',
            'details_heading' => 'Build an SEO plan around measurable goals',
            'details' => ['Relevant search topics and the landing pages that answer them.', 'Crawlability, page structure, internal links and useful descriptions.', 'Search impressions, qualified enquiries and content improvements over time.'],
            'brief_heading' => 'What to fix first in an SEO audit',
            'brief' => 'Start with pages that already get impressions for searches tied to your services. Check that Google can index them, that each page answers the search, and that visitors can take the next step. For a local business, check that service areas and contact details match your Google Business Profile.',
            'guides' => [
                'local-seo-checklist-small-businesses-india' => 'Local SEO checklist for small businesses',
                'seo-vs-geo-vs-aeo' => 'How SEO, GEO and AEO differ',
            ],
            'cta' => 'Discuss an SEO audit',
        ],
    ],
];
