<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\NavigationItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $brandAssets = SeedMediaGenerator::generateAll();

        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@smartnetinformatics.com'],
            [
                'name' => 'Smartnet Administrator',
                'password' => Hash::make('Admin@12345'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Site Settings — Real data from https://www.smartnetinfo.com/
        $settings = [
            // Brand
            ['group' => 'brand', 'key' => 'site_name', 'label' => 'Company / Site Name', 'type' => 'text', 'value' => 'Smartnet Informatics', 'description' => 'Displayed in browser title, header fallback, and emails.', 'sort_order' => 1],
            ['group' => 'brand', 'key' => 'site_tagline', 'label' => 'Site Tagline', 'type' => 'text', 'value' => 'IT, Audio/Visual & Electronic Security Integration Partner Since 2002', 'description' => 'Short tagline describing the business.', 'sort_order' => 2],
            ['group' => 'brand', 'key' => 'site_logo', 'label' => 'Header Logo (Light Background)', 'type' => 'image', 'value' => $brandAssets['logo_light'], 'description' => 'Recommended SVG or transparent PNG (220x48px).', 'sort_order' => 3],
            ['group' => 'brand', 'key' => 'site_logo_dark', 'label' => 'Footer Logo (Dark Background)', 'type' => 'image', 'value' => $brandAssets['logo_dark'], 'description' => 'Used in the dark footer section.', 'sort_order' => 4],
            ['group' => 'brand', 'key' => 'site_favicon', 'label' => 'Browser Favicon', 'type' => 'image', 'value' => $brandAssets['favicon'], 'description' => 'Square icon shown in browser tabs.', 'sort_order' => 5],

            // Theme
            ['group' => 'theme', 'key' => 'primary_color', 'label' => 'Primary Brand Color', 'type' => 'color', 'value' => '#4F46E5', 'description' => 'Main buttons, links, and active highlights.', 'sort_order' => 1],
            ['group' => 'theme', 'key' => 'accent_color', 'label' => 'Accent Color', 'type' => 'color', 'value' => '#06B6D4', 'description' => 'Gradients, badges, and secondary highlights.', 'sort_order' => 2],
            ['group' => 'theme', 'key' => 'secondary_color', 'label' => 'Dark Surface Color', 'type' => 'color', 'value' => '#0F172A', 'description' => 'Hero dark gradients and footer background.', 'sort_order' => 3],

            // Header
            ['group' => 'header', 'key' => 'header_announcement_enabled', 'label' => 'Show Top Announcement Bar', 'type' => 'boolean', 'value' => '1', 'description' => 'Toggle the slim contact & announcement bar above the navbar.', 'sort_order' => 1],
            ['group' => 'header', 'key' => 'header_announcement_text', 'label' => 'Top Bar Announcement Text', 'type' => 'text', 'value' => 'Trusted System Integration Partner Since 2002 — Kochi, Kerala', 'description' => 'Left message in the top bar.', 'sort_order' => 2],
            ['group' => 'header', 'key' => 'header_phone', 'label' => 'Header Phone Number', 'type' => 'text', 'value' => '+91 98461 36665', 'description' => 'Displayed in the top bar.', 'sort_order' => 3],
            ['group' => 'header', 'key' => 'header_email', 'label' => 'Header Email Address', 'type' => 'text', 'value' => 'info@smartnetinfo.com', 'description' => 'Displayed in the top bar.', 'sort_order' => 4],
            ['group' => 'header', 'key' => 'header_cta_text', 'label' => 'Header CTA Button Text', 'type' => 'text', 'value' => 'Get a Quote', 'description' => 'Primary button on the right of the header.', 'sort_order' => 5],
            ['group' => 'header', 'key' => 'header_cta_url', 'label' => 'Header CTA Button URL', 'type' => 'text', 'value' => '/contact', 'description' => 'Destination URL when header CTA button is clicked.', 'sort_order' => 6],
            ['group' => 'header', 'key' => 'header_sticky', 'label' => 'Sticky Header', 'type' => 'boolean', 'value' => '1', 'description' => 'Keep navigation bar pinned at the top while scrolling.', 'sort_order' => 7],

            // Footer
            ['group' => 'footer', 'key' => 'footer_cta_badge', 'label' => 'Pre-Footer CTA Badge', 'type' => 'text', 'value' => 'TRUSTED SINCE 2002', 'description' => 'Small badge above footer CTA banner.', 'sort_order' => 1],
            ['group' => 'footer', 'key' => 'footer_cta_title', 'label' => 'Pre-Footer CTA Heading', 'type' => 'text', 'value' => 'Your Trusted Partner for End-to-End Integration', 'description' => 'Main headline in the pre-footer banner.', 'sort_order' => 2],
            ['group' => 'footer', 'key' => 'footer_cta_subtitle', 'label' => 'Pre-Footer CTA Subtitle', 'type' => 'textarea', 'value' => 'Consult with our architects for Enterprise Networking, Data Centers, Cloud Computing, IT Security, Audio/Visual Systems, Electronic Security, and Power Solutions.', 'description' => 'Supporting description in the pre-footer banner.', 'sort_order' => 3],
            ['group' => 'footer', 'key' => 'footer_cta_button_text', 'label' => 'Pre-Footer CTA Button Text', 'type' => 'text', 'value' => 'Talk to Our Team', 'description' => 'Button label in the pre-footer banner.', 'sort_order' => 4],
            ['group' => 'footer', 'key' => 'footer_cta_button_url', 'label' => 'Pre-Footer CTA Button URL', 'type' => 'text', 'value' => '/contact', 'description' => 'Link for the pre-footer CTA button.', 'sort_order' => 5],
            ['group' => 'footer', 'key' => 'footer_about_text', 'label' => 'Footer Brand Summary', 'type' => 'textarea', 'value' => 'Operating since 2002 in Kochi, Kerala, Smartnet Informatics is a trusted system integration partner across Information Technology, Audio/Visual, Electronic Security, and Power Solutions.', 'description' => 'Short company bio under the footer logo.', 'sort_order' => 6],
            ['group' => 'footer', 'key' => 'footer_copyright', 'label' => 'Footer Copyright Text', 'type' => 'text', 'value' => '© 2026 Smartnet Informatics. All rights reserved.', 'description' => 'Bottom copyright line.', 'sort_order' => 7],
            ['group' => 'footer', 'key' => 'footer_bottom_note', 'label' => 'Footer Right Note', 'type' => 'text', 'value' => 'Chalikkavattom, Kochi · Kerala, India', 'description' => 'Right-side bottom bar note.', 'sort_order' => 8],
            ['group' => 'footer', 'key' => 'social_linkedin', 'label' => 'LinkedIn URL', 'type' => 'url', 'value' => 'https://linkedin.com', 'description' => 'Leave blank to hide icon.', 'sort_order' => 9],
            ['group' => 'footer', 'key' => 'social_twitter', 'label' => 'X / Twitter URL', 'type' => 'url', 'value' => '', 'description' => 'Leave blank to hide icon.', 'sort_order' => 10],
            ['group' => 'footer', 'key' => 'social_instagram', 'label' => 'Instagram URL', 'type' => 'url', 'value' => '', 'description' => 'Leave blank to hide icon.', 'sort_order' => 11],
            ['group' => 'footer', 'key' => 'social_facebook', 'label' => 'Facebook URL', 'type' => 'url', 'value' => '', 'description' => 'Leave blank to hide icon.', 'sort_order' => 12],
            ['group' => 'footer', 'key' => 'social_whatsapp', 'label' => 'WhatsApp URL', 'type' => 'url', 'value' => 'https://wa.me/919846136665', 'description' => 'Leave blank to hide icon.', 'sort_order' => 13],

            // Contact — Verified from https://www.smartnetinfo.com/
            ['group' => 'contact', 'key' => 'contact_email', 'label' => 'Primary Email', 'type' => 'text', 'value' => 'info@smartnetinfo.com', 'description' => 'Shown on Contact page & footer.', 'sort_order' => 1],
            ['group' => 'contact', 'key' => 'contact_support_email', 'label' => 'Support Desk Email', 'type' => 'text', 'value' => 'support@smartnetinfo.com', 'description' => 'Secondary technical support email.', 'sort_order' => 2],
            ['group' => 'contact', 'key' => 'contact_phone', 'label' => 'Primary Phone', 'type' => 'text', 'value' => '+91 98461 36665', 'description' => 'Primary mobile / WhatsApp support line.', 'sort_order' => 3],
            ['group' => 'contact', 'key' => 'contact_phone_secondary', 'label' => 'Office Landline', 'type' => 'text', 'value' => '+91 484 2808632 / 2806664', 'description' => 'Office landline numbers.', 'sort_order' => 4],
            ['group' => 'contact', 'key' => 'contact_address', 'label' => 'Office Address', 'type' => 'textarea', 'value' => "Bldg No: 47/1413, Juma-Masjid Road\nChalikkavattom, Kochi - 682028\nKerala, India", 'description' => 'Physical headquarters address.', 'sort_order' => 5],
            ['group' => 'contact', 'key' => 'contact_hours', 'label' => 'Business Hours', 'type' => 'text', 'value' => 'Mon – Sat: 9:30 AM – 6:30 PM IST (Dedicated AMC Support)', 'description' => 'Working hours shown on Contact page.', 'sort_order' => 6],
            ['group' => 'contact', 'key' => 'contact_map_embed', 'label' => 'Google Map Embed URL', 'type' => 'url', 'value' => 'https://www.google.com/maps?q=Chalikkavattom+Kochi+682028&output=embed', 'description' => 'Iframe embed URL for Contact page map.', 'sort_order' => 7],

            // SEO
            ['group' => 'seo', 'key' => 'meta_default_title', 'label' => 'Default SEO Title', 'type' => 'text', 'value' => 'Smartnet Informatics | IT, Audio/Visual & Electronic Security Solutions, Kochi', 'description' => 'Fallback meta title.', 'sort_order' => 1],
            ['group' => 'seo', 'key' => 'meta_default_description', 'label' => 'Default SEO Description', 'type' => 'textarea', 'value' => 'Smartnet Informatics (since 2002, Kochi) delivers Enterprise Networking, Cloud Computing, Data Centers, IT Security, Audio/Visual, Video Conferencing, Virtualization, Electronic Security, and Power Solutions.', 'description' => 'Fallback meta description.', 'sort_order' => 2],
        ];

        foreach ($settings as $item) {
            SiteSetting::updateOrCreate(['key' => $item['key']], $item);
        }
        SiteSetting::clearCache();

        // 3. Navigation Items
        if (NavigationItem::count() === 0) {
            $navItems = [
                ['location' => 'header', 'label' => 'Home', 'url' => '/', 'sort_order' => 1],
                ['location' => 'header', 'label' => 'About Us', 'url' => '/about', 'sort_order' => 2],
                ['location' => 'header', 'label' => 'Services', 'url' => '/services', 'sort_order' => 3],
                ['location' => 'header', 'label' => 'Gallery', 'url' => '/gallery', 'sort_order' => 4],
                ['location' => 'header', 'label' => 'Contact', 'url' => '/contact', 'sort_order' => 5],

                ['location' => 'footer_quick', 'label' => 'Home', 'url' => '/', 'sort_order' => 1],
                ['location' => 'footer_quick', 'label' => 'About Smartnet', 'url' => '/about', 'sort_order' => 2],
                ['location' => 'footer_quick', 'label' => 'Solutions & Services', 'url' => '/services', 'sort_order' => 3],
                ['location' => 'footer_quick', 'label' => 'Project Gallery', 'url' => '/gallery', 'sort_order' => 4],
                ['location' => 'footer_quick', 'label' => 'Contact Us', 'url' => '/contact', 'sort_order' => 5],

                ['location' => 'footer_legal', 'label' => 'Power & AMC', 'url' => '/services/power-solutions-amc', 'sort_order' => 1],
                ['location' => 'footer_legal', 'label' => 'IT Security', 'url' => '/services/it-security', 'sort_order' => 2],
                ['location' => 'footer_legal', 'label' => 'Request Quote', 'url' => '/contact', 'sort_order' => 3],
            ];
            foreach ($navItems as $nav) {
                NavigationItem::create($nav);
            }
        } else {
            NavigationItem::where('location', 'footer_legal')->where('url', '/services/managed-it-noc')->update([
                'label' => 'Power & AMC',
                'url' => '/services/power-solutions-amc',
            ]);
            NavigationItem::where('location', 'footer_legal')->where('url', '/services/cybersecurity-audits')->update([
                'label' => 'IT Security',
                'url' => '/services/it-security',
            ]);
        }

        // 4. Pages (5 Core Frontend Pages) — Real copy aligned with https://www.smartnetinfo.com/
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Home',
                'meta_title' => 'Smartnet Informatics | Enterprise IT, A/V & Electronic Security Integration',
                'meta_description' => 'Since 2002, Smartnet Informatics has been Kochi’s trusted integration partner across Networking, Cloud, Data Centers, IT Security, Audio/Visual, and Electronic Security.',
                'hero_badge' => 'EST. 2002 // KOCHI, INDIA',
                'hero_title' => 'SMARTNET INFORMATICS',
                'hero_subtitle' => 'Your trusted integration partner for Information Technology, Audio/Visual, Electronic Security & Power Solutions.',
                'hero_cta_text' => 'Explore Solutions',
                'hero_cta_url' => '/services',
                'hero_secondary_cta_text' => 'Request Consultation',
                'hero_secondary_cta_url' => '/contact',
                'hero_image' => 'cms/pages/home-hero.svg',
                'section_1_title' => '20+ Years Integrating People, Technology & Business',
                'section_1_subtitle' => 'TRUSTED INTEGRATION PARTNER',
                'section_1_content' => "Operating since 2002 from Kochi, Kerala, Smartnet Informatics delivers vendor-neutral consulting, system integration, and dedicated lifecycle support across Enterprise, Public Sector, Banking, Retail, Healthcare, and Education.\n\nFrom ANSI/TIA-942 data centers and multi-cloud environments to smart boardrooms, ANPR surveillance, and industrial UPS power systems — we unify every layer under one accountable engineering team.",
                'section_1_image' => 'cms/pages/home-about.svg',
                'section_2_title' => 'Deployments & Infrastructure Highlights',
                'section_2_subtitle' => 'PROVEN INTEGRATIONS',
                'section_2_content' => 'Explore enterprise networking rollouts, data center racks, hybrid cloud setups, A/V boardrooms, and electronic security installations.',
                'extra_data' => [
                    'stats' => [
                        ['value' => '20+', 'label' => 'Years Experience (Since 2002)'],
                        ['value' => '100+', 'label' => 'Clients Across Sectors'],
                        ['value' => '8', 'label' => 'Core Integration Domains'],
                        ['value' => '24/7', 'label' => 'AMC & Technical Support'],
                    ],
                    'pillars' => [
                        ['title' => 'Vendor-Neutral Consulting', 'description' => 'Goal-oriented environment audits and best-fit architectures with Microsoft, Google Cloud, VMware, Dell, Check Point, Arcserve & SAP.'],
                        ['title' => 'Turnkey System Integration', 'description' => 'End-to-end design, supply, installation, testing, and commissioning across IT, Audio/Visual, Security & Power.'],
                        ['title' => 'Lifecycle Support & AMC', 'description' => 'Dedicated Annual Maintenance Contracts, UPS/hardware repair workflows, and responsive support desk backing.'],
                    ],
                    'services_heading' => 'Integrated Technology Solutions',
                    'services_subheading' => 'Explore our core enterprise IT, Audio/Visual, Electronic Security, and critical power solutions.',
                ],
            ],
            [
                'slug' => 'about',
                'title' => 'About Us',
                'meta_title' => 'About Us | Smartnet Informatics — Since 2002',
                'meta_description' => 'Learn about Smartnet Informatics — over 20 years of trusted IT, Audio/Visual, Electronic Security, and Power Solutions integration in Kochi, Kerala.',
                'hero_badge' => 'ESTABLISHED 2002',
                'hero_title' => 'Bringing Together People, Technology & Business.',
                'hero_subtitle' => 'With 20+ years of experience, Smartnet Informatics is a trusted system integration partner serving Enterprise, Government, Banking, Healthcare, Retail, and Education sectors across India.',
                'hero_cta_text' => 'Explore Solutions',
                'hero_cta_url' => '/services',
                'hero_secondary_cta_text' => 'Contact Us',
                'hero_secondary_cta_url' => '/contact',
                'hero_image' => 'cms/pages/about-hero.svg',
                'section_1_title' => 'Our Story & Quality Approach',
                'section_1_subtitle' => 'OVER TWO DECADES OF EXCELLENCE',
                'section_1_content' => "Founded in 2002 in Kochi, Kerala, Smartnet Informatics was built to simplify complex enterprise technology by unifying Networking, Data Centers, Cloud Computing, IT Security, Audio/Visual, Electronic Security, Virtualization, and Power Solutions under one trusted partner.\n\nOur skilled solution architects, implementation engineers, and proactive customer care teams work closely with every client to deeply understand current and future requirements — exceeding expectations through leadership and reliable execution.",
                'section_1_image' => 'cms/pages/home-about.svg',
                'section_2_title' => 'Principles That Guide Every Integration',
                'section_2_subtitle' => 'QUALITY POLICY',
                'section_2_content' => 'Every deployment is engineered to minimize operational complexity, optimize Total Cost of Ownership (TCO), and deliver sustainable progress.',
                'extra_data' => [
                    'mission' => 'Our Mission is to help companies optimize their IT and business investments and transform into resilient digital enterprises through vendor-neutral consulting, integration, and dependable support.',
                    'vision' => 'Our Vision is the effective integration of technology and humanity through Planning, Programming, Training, and Consulting — building the firm of the future.',
                    'values' => [
                        ['title' => 'Customer Focus', 'description' => 'Deeply understanding current and future customer needs to deliver measurable, lasting value.'],
                        ['title' => 'Vendor-Neutral Advice', 'description' => 'Unbiased guidance powered by global alliances with Microsoft, Google, VMware, Dell, Check Point, Arcserve & SAP.'],
                        ['title' => 'Quality & Reliability', 'description' => 'Standards-aligned designs including ANSI/TIA-942 data centers and enterprise security governance.'],
                        ['title' => 'Lifecycle Commitment', 'description' => 'Standing behind every installation with Annual Maintenance Contracts (AMC) and rapid support.'],
                    ],
                ],
            ],
            [
                'slug' => 'services',
                'title' => 'Solutions & Services',
                'meta_title' => 'Solutions & Services | Smartnet Informatics',
                'meta_description' => 'Explore Smartnet Informatics solutions: Enterprise Networking, Cloud Computing, IT Security, Data Centers, Audio/Visual, Electronic Security, Virtualization, Servers & Storage, and Power Solutions.',
                'hero_badge' => 'CORE SOLUTIONS',
                'hero_title' => 'End-to-End IT, A/V, Security & Power Solutions.',
                'hero_subtitle' => 'Select any integration domain below to view capabilities, deployment methodology, technical highlights, and support options.',
                'hero_cta_text' => 'Request Proposal',
                'hero_cta_url' => '/contact',
                'hero_secondary_cta_text' => 'View Gallery',
                'hero_secondary_cta_url' => '/gallery',
                'hero_image' => 'cms/pages/services-hero.svg',
                'section_1_title' => 'Specialized Domains, One Integration Partner',
                'section_1_subtitle' => 'COMPLETE PORTFOLIO',
                'section_1_content' => 'From enterprise wired/wireless networks and ANSI/TIA-942 data centers to boardroom A/V, ANPR cameras, and industrial UPS power backups.',
                'extra_data' => [
                    'process_banner_title' => 'How Every Integration Works',
                    'process_banner_subtitle' => 'Structured consultancy, architecture design, turnkey deployment, and AMC lifecycle care.',
                ],
            ],
            [
                'slug' => 'gallery',
                'title' => 'Gallery',
                'meta_title' => 'Gallery | Smartnet Informatics',
                'meta_description' => 'Browse Smartnet Informatics project showcases: Data Centers, Networking, Cloud, A/V Boardrooms, and Electronic Security installations.',
                'hero_badge' => 'PROJECT ARCHIVE',
                'hero_title' => 'Inside Our Installations & Enterprise Deployments.',
                'hero_subtitle' => 'A showcase of data center racks, campus networking, cloud migrations, security command setups, and smart workspace integrations.',
                'hero_cta_text' => 'Start Your Project',
                'hero_cta_url' => '/contact',
                'hero_image' => 'cms/pages/gallery-hero.svg',
                'section_1_title' => 'Featured Installations & Work',
                'section_1_subtitle' => 'FILTER BY CATEGORY',
                'section_1_content' => 'Click any showcase card to inspect full details and deployment scope.',
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact Us',
                'meta_title' => 'Contact Us | Smartnet Informatics — Kochi, Kerala',
                'meta_description' => 'Reach Smartnet Informatics at Chalikkavattom, Kochi. Call +91 98461 36665 / +91 484 2808632 or email info@smartnetinfo.com.',
                'hero_badge' => 'KOCHI HEADQUARTERS',
                'hero_title' => 'Let’s Plan Your Next Technology Integration.',
                'hero_subtitle' => 'Reach our consulting and support teams at Chalikkavattom, Kochi for quotes, AMC renewals, environment audits, or technical assistance.',
                'hero_image' => 'cms/pages/contact-hero.svg',
                'section_1_title' => 'Send Us an Inquiry',
                'section_1_subtitle' => 'DIRECT RESPONSE',
                'section_1_content' => 'Share your requirement, site details, or preferred solution. Our architects and support desk respond promptly.',
                'extra_data' => [
                    'response_sla' => 'Direct Support: +91 98461 36665 · info@smartnetinfo.com',
                ],
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(['slug' => $pageData['slug']], $pageData);
        }

        // 5. Real Core Solutions from https://www.smartnetinfo.com/
        $services = [
            [
                'title' => 'Enterprise Networking',
                'slug' => 'enterprise-networking',
                'category' => 'IT Infrastructure',
                'badge' => 'Core Solution',
                'icon' => 'globe',
                'short_description' => 'Wired and wireless enterprise network design, optimization, and deployment built to scale bandwidth, simplify operations, and power digital transformation.',
                'card_image' => 'cms/services/networking.svg',
                'hero_image' => 'cms/services/networking.svg',
                'overview_title' => 'High-Performance Wired & Wireless Enterprise Networks',
                'overview_content' => "Smartnet Informatics designs, deploys, and optimizes resilient wired and wireless networks that form the backbone of modern enterprises, public sector campuses, banks, and smart offices.\n\nOur vendor-neutral networking practice scales bandwidth seamlessly, improves visibility, and simplifies day-to-day operations for high-availability digital workloads.",
                'highlights' => [
                    ['label' => 'Coverage', 'value' => 'Wired & Wireless'],
                    ['label' => 'Architecture', 'value' => 'Multi-Branch LAN/WAN'],
                    ['label' => 'Approach', 'value' => 'Vendor-Neutral'],
                    ['label' => 'Support', 'value' => 'Deployment + AMC'],
                ],
                'features' => [
                    ['title' => 'Enterprise LAN / WAN Switching', 'description' => 'Scalable core, distribution, and access switching designed for uninterrupted throughput.'],
                    ['title' => 'High-Density Wireless Networks', 'description' => 'Reliable enterprise Wi-Fi engineered for corporate offices, campuses, hospitals, and retail.'],
                    ['title' => 'Network Audits & Optimization', 'description' => 'Environment assessments removing bottlenecks and simplifying network complexity.'],
                    ['title' => 'Structured Cabling & Fiber', 'description' => 'Cleanly documented rack dressing, patch panels, and fiber backbones.'],
                ],
                'process_steps' => [
                    ['step' => '01', 'title' => 'Environment Audit', 'description' => 'Assess existing topology, traffic growth, and operational challenges.'],
                    ['step' => '02', 'title' => 'Architecture Design', 'description' => 'Build vendor-neutral wired/wireless blueprints tailored to business goals.'],
                    ['step' => '03', 'title' => 'Turnkey Deployment', 'description' => 'Install, configure, label, and stress-test switches, routers, and access points.'],
                    ['step' => '04', 'title' => 'Optimization & AMC', 'description' => 'Ongoing monitoring, lifecycle backing, and Annual Maintenance Contracts.'],
                ],
                'faqs' => [
                    ['question' => 'Do you support both hardware supply and on-site installation?', 'answer' => 'Yes — Smartnet Informatics handles consulting, sourcing from leading OEMs, installation, testing, and ongoing AMC support.'],
                    ['question' => 'Which industries do you deploy enterprise networks for?', 'answer' => 'We serve corporate enterprises, public sector organizations, banking institutions, healthcare, education, and retail.'],
                ],
                'template_style' => 'split',
                'cta_title' => 'Scale Your Enterprise Network With Confidence',
                'cta_subtitle' => 'Schedule a network environment audit with our Kochi consulting team.',
                'cta_button_text' => 'Request Network Consultation',
                'meta_title' => 'Enterprise Networking Solutions | Smartnet Informatics',
                'meta_description' => 'Wired and wireless enterprise networking design, optimization, and deployment by Smartnet Informatics, Kochi.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Cloud Computing',
                'slug' => 'cloud-computing',
                'category' => 'Cloud & Virtualization',
                'badge' => 'Multi-Cloud',
                'icon' => 'cloud',
                'short_description' => 'Consulting, migration, and management across public, private, hybrid, and multi-cloud platforms including AWS, Microsoft Azure, and Google Cloud.',
                'card_image' => 'cms/services/cloud-devops.svg',
                'hero_image' => 'cms/services/cloud-devops.svg',
                'overview_title' => 'Public, Private, Hybrid & Multi-Cloud Solutions',
                'overview_content' => "Smartnet Informatics helps businesses modernize infrastructure, minimize upfront capital expenditure, and accelerate agility through tailored cloud adoption strategies.\n\nWhether adopting AWS, Microsoft Azure, Google Cloud, or a hybrid on-premise architecture, our specialists handle consulting, seamless migration, governance, and continuous optimization.",
                'highlights' => [
                    ['label' => 'Platforms', 'value' => 'AWS / Azure / GCP'],
                    ['label' => 'Models', 'value' => 'Public / Hybrid / Multi'],
                    ['label' => 'Goal', 'value' => 'Lower Upfront Cost'],
                    ['label' => 'Security', 'value' => 'Backup & Governance'],
                ],
                'features' => [
                    ['title' => 'Cloud Readiness Consulting', 'description' => 'Vendor-neutral roadmap aligning workloads with the right cloud model and budget.'],
                    ['title' => 'AWS, Azure & Google Cloud Migration', 'description' => 'Controlled, low-risk migration from legacy servers to scalable cloud platforms.'],
                    ['title' => 'Hybrid & Private Cloud Design', 'description' => 'Seamless integration connecting local data centers with public cloud capacity.'],
                    ['title' => 'Backup & Continuity Management', 'description' => 'Automated cloud backup, recovery policies, and Arcserve-backed protection.'],
                ],
                'process_steps' => [
                    ['step' => '01', 'title' => 'Workload Assessment', 'description' => 'Evaluate performance needs, compliance boundaries, and TCO.'],
                    ['step' => '02', 'title' => 'Cloud Blueprint', 'description' => 'Architect public, private, or hybrid infrastructure with security controls.'],
                    ['step' => '03', 'title' => 'Guided Migration', 'description' => 'Stage, validate, and cut over workloads with minimal disruption.'],
                    ['step' => '04', 'title' => 'Lifecycle Management', 'description' => 'Continuous monitoring, patching, and cost optimization.'],
                ],
                'faqs' => [
                    ['question' => 'Which cloud platforms does Smartnet Informatics support?', 'answer' => 'We support AWS, Microsoft Azure, Google Cloud, as well as private and hybrid cloud deployments.'],
                ],
                'template_style' => 'modern',
                'cta_title' => 'Plan Your Cloud Transformation',
                'cta_subtitle' => 'Consult our architects on public, private, or hybrid cloud adoption.',
                'cta_button_text' => 'Book Cloud Consultation',
                'meta_title' => 'Cloud Computing Solutions | Smartnet Informatics',
                'meta_description' => 'AWS, Microsoft Azure, Google Cloud, and hybrid cloud integration by Smartnet Informatics.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'IT Security',
                'slug' => 'it-security',
                'category' => 'Security',
                'badge' => 'Zero-Risk Focus',
                'icon' => 'shield',
                'short_description' => 'Multi-layered network security, identity & access governance, data protection, and threat mitigation safeguarding mission-critical assets.',
                'card_image' => 'cms/services/cybersecurity.svg',
                'hero_image' => 'cms/services/cybersecurity.svg',
                'overview_title' => 'Comprehensive Network, Identity & Data Security',
                'overview_content' => "Dynamic cyber threats require layered protection across every user, endpoint, network perimeter, and database.\n\nSmartnet Informatics delivers enterprise IT security solutions — partnering with industry leaders like Check Point — covering firewall architecture, identity and access governance, risk management, and data protection.",
                'highlights' => [
                    ['label' => 'Coverage', 'value' => 'Network + Data + IAM'],
                    ['label' => 'Alliances', 'value' => 'Check Point & OEMs'],
                    ['label' => 'Focus', 'value' => 'Breach Prevention'],
                    ['label' => 'Compliance', 'value' => 'Risk Governance'],
                ],
                'features' => [
                    ['title' => 'Next-Gen Network Security', 'description' => 'Perimeter firewalls, intrusion prevention, VPN gateways, and traffic inspection.'],
                    ['title' => 'Identity & Access Governance', 'description' => 'Granular access policies ensuring only authorized users reach critical resources.'],
                    ['title' => 'Data Protection & Recovery', 'description' => 'Encryption, endpoint safeguards, and resilient backup strategies against ransomware.'],
                    ['title' => 'Security Audits & Consulting', 'description' => 'Actionable risk assessments hardening enterprise and public-sector IT environments.'],
                ],
                'process_steps' => [
                    ['step' => '01', 'title' => 'Risk Assessment', 'description' => 'Audit perimeter gateways, access rules, and data exposure points.'],
                    ['step' => '02', 'title' => 'Defense Architecture', 'description' => 'Design multi-layered firewall, IAM, and data protection controls.'],
                    ['step' => '03', 'title' => 'Policy Deployment', 'description' => 'Implement hardened configurations with zero operational friction.'],
                    ['step' => '04', 'title' => 'Ongoing Governance', 'description' => 'Update signatures, monitor anomalies, and review compliance readiness.'],
                ],
                'faqs' => [
                    ['question' => 'Do you provide firewall upgrades and ongoing security AMC?', 'answer' => 'Yes — we supply, deploy, tune, and maintain enterprise firewalls and security appliances under flexible AMC plans.'],
                ],
                'template_style' => 'immersive',
                'cta_title' => 'Strengthen Your Enterprise Security Posture',
                'cta_subtitle' => 'Protect networks, identities, and business data from evolving threats.',
                'cta_button_text' => 'Request Security Review',
                'meta_title' => 'IT Security Solutions | Smartnet Informatics',
                'meta_description' => 'Network security, identity governance, and data protection solutions from Smartnet Informatics.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Data Center Solutions',
                'slug' => 'data-center-solutions',
                'category' => 'IT Infrastructure',
                'badge' => 'ANSI/TIA-942',
                'icon' => 'server',
                'short_description' => 'ANSI/TIA-942 aligned server, storage, rack, cooling, and network connectivity portfolios built for high availability and fault tolerance.',
                'card_image' => 'cms/services/managed-it.svg',
                'hero_image' => 'cms/services/managed-it.svg',
                'overview_title' => 'High-Availability, Standards-Aligned Data Center Architecture',
                'overview_content' => "Smartnet Informatics designs and integrates complete data center environments covering compute, storage, structured connectivity, precision cooling, and critical power backup.\n\nAligned with ANSI/TIA-942 standards, our solutions deliver fault tolerance, virtualization readiness, and seamless scalability for multi-cloud enterprise workloads.",
                'highlights' => [
                    ['label' => 'Standard', 'value' => 'ANSI/TIA-942 Aligned'],
                    ['label' => 'Resilience', 'value' => 'Fault-Tolerant'],
                    ['label' => 'Scope', 'value' => 'Compute + Power + Cooling'],
                    ['label' => 'Availability', 'value' => '24x7 Ready'],
                ],
                'features' => [
                    ['title' => 'Server & Storage Connectivity', 'description' => 'High-density racks, fiber interconnects, and redundant switching fabrics.'],
                    ['title' => 'Power & Precision Cooling', 'description' => 'Integrated UPS distribution, battery banks, and thermal management infrastructure.'],
                    ['title' => 'Virtualization & Multi-Cloud Ready', 'description' => 'Architected for modern VMware clusters and hybrid cloud extensions.'],
                    ['title' => 'Complete Commissioning & Docs', 'description' => 'Tested, labeled, and documented racks handed over with lifecycle support.'],
                ],
                'process_steps' => [
                    ['step' => '01', 'title' => 'Capacity Planning', 'description' => 'Size racks, power loads, cooling envelopes, and growth headroom.'],
                    ['step' => '02', 'title' => 'ANSI/TIA-942 Design', 'description' => 'Produce redundancy, cabling, and physical layout blueprints.'],
                    ['step' => '03', 'title' => 'Build & Integration', 'description' => 'Deploy racks, servers, storage, power, and cooling systems.'],
                    ['step' => '04', 'title' => 'Testing & AMC Care', 'description' => 'Load-test failover paths and provide ongoing maintenance support.'],
                ],
                'faqs' => [
                    ['question' => 'Can you build server rooms from scratch including UPS and cooling?', 'answer' => 'Yes — we execute turnkey server room and data center projects including racks, cabling, servers, Online UPS, and precision cooling.'],
                ],
                'template_style' => 'modern',
                'cta_title' => 'Build a Fault-Tolerant Data Center',
                'cta_subtitle' => 'Consult our architects on ANSI/TIA-942 aligned server room design.',
                'cta_button_text' => 'Plan Data Center',
                'meta_title' => 'Data Center Solutions | Smartnet Informatics',
                'meta_description' => 'ANSI/TIA-942 aligned data center infrastructure, servers, storage, power, and cooling by Smartnet Informatics.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Audio / Visual & Video Conferencing',
                'slug' => 'audio-visual-video-conferencing',
                'category' => 'Collaboration & A/V',
                'badge' => 'Smart Spaces',
                'icon' => 'cpu',
                'short_description' => 'Turnkey A/V integration, displays, lighting, control systems, and scalable video conferencing for boardrooms, auditoriums, and smart classrooms.',
                'card_image' => 'cms/services/data-ai.svg',
                'hero_image' => 'cms/services/data-ai.svg',
                'overview_title' => 'Modern Boardrooms, Auditoriums & Hybrid Collaboration',
                'overview_content' => "Smartnet Informatics integrates crisp audio, video, display, lighting, and intelligent control systems tailored to corporate boardrooms, auditoriums, training centers, smart classrooms, and digital signage spaces.\n\nOur scalable video conferencing platforms connect distributed teams across departments and geographies, reducing travel costs while delivering lifelike face-to-face collaboration.",
                'highlights' => [
                    ['label' => 'Spaces', 'value' => 'Boardrooms & Auditoriums'],
                    ['label' => 'Education', 'value' => 'Smart Classrooms'],
                    ['label' => 'Collaboration', 'value' => 'HD Video Conferencing'],
                    ['label' => 'Control', 'value' => 'Integrated A/V + Lighting'],
                ],
                'features' => [
                    ['title' => 'Corporate Boardrooms & Huddle Rooms', 'description' => 'One-touch video conferencing, beam-forming microphones, and ultra-bright displays.'],
                    ['title' => 'Auditorium & Training Space A/V', 'description' => 'Acoustic tuning, projection, stage lighting, and centralized control panels.'],
                    ['title' => 'Digital Smart Classrooms', 'description' => 'Interactive flat panels and hybrid lecture capture for education & healthcare.'],
                    ['title' => 'Digital Signage Networks', 'description' => 'Centrally managed display networks for retail, hospitality, and corporate lobbies.'],
                ],
                'process_steps' => [
                    ['step' => '01', 'title' => 'Space & Acoustic Survey', 'description' => 'Evaluate room dimensions, lighting, seating, and collaboration workflows.'],
                    ['step' => '02', 'title' => 'A/V System Design', 'description' => 'Specify displays, audio DSP, cameras, conferencing codecs, and controls.'],
                    ['step' => '03', 'title' => 'Precision Installation', 'description' => 'Concealed cabling, calibration, and unified touch-panel programming.'],
                    ['step' => '04', 'title' => 'Training & Support', 'description' => 'Hands-on team walkthroughs backed by responsive service care.'],
                ],
                'faqs' => [
                    ['question' => 'Do you support hybrid meetings for remote staff?', 'answer' => 'Yes — our conferencing systems deliver crystal-clear audio/video integration connecting in-room and remote participants effortlessly.'],
                ],
                'template_style' => 'split',
                'cta_title' => 'Upgrade Your Boardrooms & Collaboration Spaces',
                'cta_subtitle' => 'Request a room assessment and custom Audio/Visual proposal.',
                'cta_button_text' => 'Book A/V Survey',
                'meta_title' => 'Audio/Visual & Video Conferencing | Smartnet Informatics',
                'meta_description' => 'Corporate A/V integration, auditorium systems, smart classrooms, and video conferencing by Smartnet Informatics.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Electronic Security',
                'slug' => 'electronic-security',
                'category' => 'Security',
                'badge' => 'Turnkey',
                'icon' => 'shield',
                'short_description' => 'Turnkey surveillance and physical security including IP CCTV, ANPR cameras, access control, biometric attendance, boom barriers, and fire detection.',
                'card_image' => 'cms/services/cybersecurity.svg',
                'hero_image' => 'cms/services/cybersecurity.svg',
                'overview_title' => 'Integrated Surveillance, Access Control & Perimeter Protection',
                'overview_content' => "Smartnet Informatics designs and installs turnkey electronic security ecosystems for corporate offices, public venues, campuses, industrial plants, and commercial properties.\n\nFrom intelligent ANPR (Automatic Number Plate Recognition) cameras and IP CCTV to biometric attendance management, boom barriers, and fire-recognition setups, every device integrates cleanly under centralized monitoring.",
                'highlights' => [
                    ['label' => 'Surveillance', 'value' => 'IP CCTV & ANPR'],
                    ['label' => 'Access', 'value' => 'Biometric & Smart Card'],
                    ['label' => 'Perimeter', 'value' => 'Boom Barriers'],
                    ['label' => 'Safety', 'value' => 'Fire-Recognition'],
                ],
                'features' => [
                    ['title' => 'IP CCTV & ANPR Surveillance', 'description' => 'High-definition cameras with Automatic Number Plate Recognition and central NVR storage.'],
                    ['title' => 'Access Control & Biometrics', 'description' => 'Door access controllers and biometric attendance management synced with HR workflows.'],
                    ['title' => 'Automated Boom Barriers', 'description' => 'Integrated vehicle entry control for offices, apartments, and industrial gates.'],
                    ['title' => 'Fire-Recognition Setups', 'description' => 'Early-warning detection and alarm systems protecting people and physical assets.'],
                ],
                'process_steps' => [
                    ['step' => '01', 'title' => 'Site Security Audit', 'description' => 'Map blind spots, entry/exit gates, lighting conditions, and retention targets.'],
                    ['step' => '02', 'title' => 'System Blueprint', 'description' => 'Select camera optics, NVR sizing, access readers, and barrier controls.'],
                    ['step' => '03', 'title' => 'Turnkey Installation', 'description' => 'Execute conduit/cabling, mounting, network integration, and recording setup.'],
                    ['step' => '04', 'title' => 'Handover & AMC', 'description' => 'Train security personnel and maintain uptime through periodic servicing.'],
                ],
                'faqs' => [
                    ['question' => 'Can ANPR cameras integrate with boom barriers?', 'answer' => 'Yes — we deliver integrated gate automation connecting ANPR number plate recognition directly with boom barrier triggers and audit logs.'],
                ],
                'template_style' => 'immersive',
                'cta_title' => 'Protect Your Premises With Smart Security',
                'cta_subtitle' => 'Schedule an on-site surveillance and access control walkthrough.',
                'cta_button_text' => 'Request Security Survey',
                'meta_title' => 'Electronic Security Solutions | Smartnet Informatics',
                'meta_description' => 'ANPR cameras, CCTV, biometric attendance, access control, boom barriers, and fire detection by Smartnet Informatics.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'title' => 'Virtualization, Servers & Storage',
                'slug' => 'virtualization-servers-storage',
                'category' => 'Cloud & Virtualization',
                'badge' => 'VMware & Dell',
                'icon' => 'chart',
                'short_description' => 'End-to-end VMware virtualization, converged server architectures, and scalable storage systems engineered to lower TCO and ensure 24x7 availability.',
                'card_image' => 'cms/services/web-app.svg',
                'hero_image' => 'cms/services/web-app.svg',
                'overview_title' => 'Converged Compute, Storage & Virtualization Infrastructure',
                'overview_content' => "Smartnet Informatics simplifies enterprise IT for both growing businesses and large organizations using market-leading virtualization platforms like VMware alongside robust Dell server and storage hardware.\n\nOur solution architects handle architecture design, installation, integration, consolidation, and storage management to minimize hardware cost, optimize Total Cost of Ownership (TCO), and maintain 24x7 availability.",
                'highlights' => [
                    ['label' => 'Virtualization', 'value' => 'VMware Ecosystem'],
                    ['label' => 'Hardware', 'value' => 'Converged Servers / SAN'],
                    ['label' => 'Benefit', 'value' => 'Optimized TCO'],
                    ['label' => 'Availability', 'value' => '24x7 Operations'],
                ],
                'features' => [
                    ['title' => 'Server & Desktop Virtualization', 'description' => 'Run multiple workloads on fewer physical hosts with centralized administration.'],
                    ['title' => 'Network & Workspace Virtualization', 'description' => 'Flexible, automated IT delivery boosting scalability and remote productivity.'],
                    ['title' => 'Scalable Storage Management', 'description' => 'Reliable SAN/NAS storage devices engineered for performance and secure data retention.'],
                    ['title' => 'Consolidation & Migration', 'description' => 'Seamlessly consolidate aging physical servers into resilient virtual clusters.'],
                ],
                'process_steps' => [
                    ['step' => '01', 'title' => 'Infrastructure Audit', 'description' => 'Profile existing server utilization, storage growth, and bottlenecks.'],
                    ['step' => '02', 'title' => 'Converged Design', 'description' => 'Size VMware clusters, host redundancy, and backup storage tiers.'],
                    ['step' => '03', 'title' => 'Deployment & Consolidation', 'description' => 'Install hardware, build virtual pools, and migrate production workloads.'],
                    ['step' => '04', 'title' => 'Lifecycle Backing', 'description' => 'Ongoing patching, capacity checks, and support desk responsiveness.'],
                ],
                'faqs' => [
                    ['question' => 'Does virtualization really lower hardware costs?', 'answer' => 'Yes — by partitioning physical machines efficiently, organizations reduce server footprint, power consumption, cooling needs, and management overhead.'],
                ],
                'template_style' => 'modern',
                'cta_title' => 'Consolidate & Modernize Your Server Stack',
                'cta_subtitle' => 'Get a tailored virtualization and storage sizing proposal.',
                'cta_button_text' => 'Discuss Infrastructure',
                'meta_title' => 'Virtualization, Servers & Storage | Smartnet Informatics',
                'meta_description' => 'VMware virtualization, converged servers, and scalable storage solutions by Smartnet Informatics.',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'title' => 'Power Solutions & AMC',
                'slug' => 'power-solutions-amc',
                'category' => 'Power & Support',
                'badge' => 'Critical Power',
                'icon' => 'server',
                'short_description' => 'OEM distribution of Online UPS, Industrial UPS, backup batteries, data center cooling, device repair workflows, and Annual Maintenance Contracts (AMC).',
                'card_image' => 'cms/services/managed-it.svg',
                'hero_image' => 'cms/services/managed-it.svg',
                'overview_title' => 'Uninterrupted Power Infrastructure & Lifecycle Care',
                'overview_content' => "Critical IT, medical, industrial, and data center systems cannot tolerate power sags or unexpected outages.\n\nSmartnet Informatics delivers end-to-end power protection — including Online UPS, Industrial UPS systems, backup battery banks, cooling infrastructure, dedicated repair workflows, and comprehensive Annual Maintenance Contracts (AMC).",
                'highlights' => [
                    ['label' => 'Systems', 'value' => 'Online & Industrial UPS'],
                    ['label' => 'Backup', 'value' => 'Battery Banks + Cooling'],
                    ['label' => 'Contracts', 'value' => 'Comprehensive AMC'],
                    ['label' => 'Service', 'value' => 'Repair & Lifecycle Care'],
                ],
                'features' => [
                    ['title' => 'Online & Industrial UPS Systems', 'description' => 'True double-conversion backup safeguarding sensitive enterprise and industrial loads.'],
                    ['title' => 'Power Backup Battery Banks', 'description' => 'Right-sized battery racks calibrated for required runtime and safe discharge.'],
                    ['title' => 'Data Center Cooling Infrastructure', 'description' => 'Stable thermal environments protecting continuous high-density compute operations.'],
                    ['title' => 'Annual Maintenance Contracts (AMC)', 'description' => 'Scheduled preventive checks, battery health testing, and priority repair workflows.'],
                ],
                'process_steps' => [
                    ['step' => '01', 'title' => 'Load & Runtime Study', 'description' => 'Measure peak electrical loads, surge risks, and target backup duration.'],
                    ['step' => '02', 'title' => 'OEM Sizing & Proposal', 'description' => 'Specify Online/Industrial UPS units, battery banks, and cooling capacity.'],
                    ['step' => '03', 'title' => 'Installation & Testing', 'description' => 'Commission hardware with transfer tests and safety verification.'],
                    ['step' => '04', 'title' => 'Preventive AMC Care', 'description' => 'Routine inspections, rapid part replacement, and dedicated support desk.'],
                ],
                'faqs' => [
                    ['question' => 'Do you service and repair existing Online UPS units?', 'answer' => 'Yes — we operate structured device-repair workflows and flexible Annual Maintenance Contracts (AMC) for Online and Industrial UPS systems.'],
                ],
                'template_style' => 'split',
                'cta_title' => 'Keep Critical Systems Powered 24×7',
                'cta_subtitle' => 'Request a UPS sizing quote or AMC support proposal today.',
                'cta_button_text' => 'Request Power / AMC Quote',
                'meta_title' => 'Power Solutions, Online UPS & AMC | Smartnet Informatics',
                'meta_description' => 'Online UPS, Industrial UPS, backup batteries, cooling, and AMC support from Smartnet Informatics, Kochi.',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];

        // Remove old placeholder service slugs cleanly if present, then upsert real services
        $validSlugs = array_column($services, 'slug');
        Service::whereNotIn('slug', $validSlugs)->delete();

        foreach ($services as $svc) {
            Service::updateOrCreate(['slug' => $svc['slug']], $svc);
        }

        // 6. Gallery Items — Matched to Smartnet Informatics real domains
        $gallery = [
            [
                'title' => 'Tier-3 Data Center Rack Integration',
                'category' => 'Data Center',
                'caption' => 'ANSI/TIA-942 aligned dual-power core switching, structured cabling, and cooling integration.',
                'image_path' => 'cms/gallery/datacenter-rack.svg',
                'alt_text' => 'Tier-3 server rack deployment',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Corporate Boardroom A/V & Conferencing',
                'category' => 'Audio / Visual',
                'caption' => 'Integrated displays, lighting control, acoustic audio, and one-touch video conferencing.',
                'image_path' => 'cms/gallery/erp-dashboard.svg',
                'alt_text' => 'Corporate boardroom AV setup',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Electronic Security & ANPR Command',
                'category' => 'Electronic Security',
                'caption' => 'Centralized IP CCTV monitoring, ANPR gate recognition, biometric access, and boom barriers.',
                'image_path' => 'cms/gallery/noc-command.svg',
                'alt_text' => 'Electronic security monitoring center',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Hybrid & Multi-Cloud Architecture',
                'category' => 'Cloud Computing',
                'caption' => 'Seamless integration connecting on-premise VMware clusters with AWS, Azure, and Google Cloud.',
                'image_path' => 'cms/gallery/cloud-migration.svg',
                'alt_text' => 'Cloud migration architecture',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Enterprise Wired & Wireless Rollout',
                'category' => 'Networking',
                'caption' => 'High-density Wi-Fi and segmented campus switching delivering uninterrupted digital connectivity.',
                'image_path' => 'cms/gallery/campus-wifi.svg',
                'alt_text' => 'Enterprise networking rollout',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'IT Security & Firewall Hardening',
                'category' => 'IT Security',
                'caption' => 'Multi-layered Check Point firewall governance, access control, and enterprise data protection.',
                'image_path' => 'cms/gallery/security-soc.svg',
                'alt_text' => 'IT security hardening',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];
        GalleryItem::query()->delete();
        foreach ($gallery as $g) {
            GalleryItem::create($g);
        }

        // 7. Team Members (generic real roles representing Smartnet Informatics' setup)
        TeamMember::query()->delete();
        $team = [
            [
                'name' => 'Solution Architecture Team',
                'role' => 'IT, Data Center & Cloud Consulting',
                'bio' => 'Vendor-neutral architects designing ANSI/TIA-942 data centers, enterprise networks, and hybrid cloud environments.',
                'photo_path' => 'cms/team/arjun.svg',
                'linkedin_url' => 'https://linkedin.com',
                'sort_order' => 1,
            ],
            [
                'name' => 'A/V & Collaboration Engineers',
                'role' => 'Audio/Visual & Video Conferencing',
                'bio' => 'Specialists delivering boardrooms, auditoriums, smart classrooms, and scalable video conferencing integrations.',
                'photo_path' => 'cms/team/fathima.svg',
                'linkedin_url' => 'https://linkedin.com',
                'sort_order' => 2,
            ],
            [
                'name' => 'Security Integration Division',
                'role' => 'IT & Electronic Security',
                'bio' => 'Engineers deploying Check Point network security, IP CCTV, ANPR cameras, biometrics, and boom barriers.',
                'photo_path' => 'cms/team/rahul.svg',
                'linkedin_url' => 'https://linkedin.com',
                'sort_order' => 3,
            ],
            [
                'name' => 'Customer Care & AMC Desk',
                'role' => 'Power Solutions & Lifecycle Support',
                'bio' => 'Dedicated support professionals handling Online UPS repairs, preventive maintenance, and AMC contracts.',
                'photo_path' => 'cms/team/sneha.svg',
                'linkedin_url' => 'https://linkedin.com',
                'sort_order' => 4,
            ],
        ];
        foreach ($team as $member) {
            TeamMember::create($member);
        }

        // 8. Testimonials (sector-representative feedback until client quotes are supplied in Admin CMS)
        Testimonial::query()->delete();
        $testimonials = [
            [
                'client_name' => 'IT Infrastructure Head',
                'client_role' => 'Enterprise Sector',
                'company_name' => 'Kochi Corporate Client',
                'quote' => 'Smartnet Informatics redesigned our campus networking and data center racks with zero disruption. Their vendor-neutral advice saved significant capital expenditure.',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Facilities & Operations Lead',
                'client_role' => 'Healthcare & Education',
                'company_name' => 'Regional Campus Client',
                'quote' => 'From smart classroom A/V and video conferencing to ANPR gate surveillance and biometric attendance, having one accountable integration partner made execution effortless.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Technology Manager',
                'client_role' => 'Banking & Finance',
                'company_name' => 'Financial Services Client',
                'quote' => 'Their IT security governance, VMware virtualization, and responsive Online UPS AMC backing give our operations dependable 24×7 peace of mind.',
                'rating' => 5,
                'sort_order' => 3,
            ],
        ];
        foreach ($testimonials as $t) {
            Testimonial::create($t);
        }

        // 9. Sample Inquiries for Admin Demo
        if (Inquiry::count() === 0) {
            $netService = Service::where('slug', 'enterprise-networking')->first();
            $avService = Service::where('slug', 'audio-visual-video-conferencing')->first();

            Inquiry::create([
                'name' => 'Operations Manager',
                'email' => 'ops@example-client.in',
                'phone' => '+91 98461 00000',
                'company' => 'Kochi Enterprise Group',
                'service_id' => $netService?->id,
                'subject' => 'Enterprise Networking & Firewall Upgrade',
                'message' => 'Looking for a vendor-neutral site audit and turnkey wired/wireless networking upgrade across our Kochi office.',
                'status' => 'new',
                'ip_address' => '127.0.0.1',
            ]);

            Inquiry::create([
                'name' => 'Admin Coordinator',
                'email' => 'admin@example-campus.in',
                'phone' => '+91 484 0000000',
                'company' => 'Regional Education Trust',
                'service_id' => $avService?->id,
                'subject' => 'Boardroom A/V & Video Conferencing Setup',
                'message' => 'Requesting consultation and quotation for an integrated conference room A/V system and smart classroom displays.',
                'status' => 'read',
                'read_at' => now()->subHours(5),
                'admin_notes' => 'Assigned to A/V engineering team for room survey.',
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}
