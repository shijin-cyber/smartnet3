<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;

class SeedMediaGenerator
{
    public static function generateAll(): array
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('cms/brand');
        $disk->makeDirectory('cms/pages');
        $disk->makeDirectory('cms/services');
        $disk->makeDirectory('cms/gallery');
        $disk->makeDirectory('cms/team');

        // Brand Logo (Light background)
        $logoLight = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 220 48" fill="none">
  <defs>
    <linearGradient id="snGrad" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#4F46E5"/>
      <stop offset="100%" stop-color="#06B6D4"/>
    </linearGradient>
  </defs>
  <rect x="2" y="4" width="40" height="40" rx="11" fill="url(#snGrad)"/>
  <path d="M14 25.5L20 19.5L25 24.5L32 16.5" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="32" cy="16.5" r="2.5" fill="#FFFFFF"/>
  <path d="M14 31.5H30" stroke="#A5F3FC" stroke-width="2.2" stroke-linecap="round"/>
  <text x="52" y="24" font-family="system-ui, -apple-system, sans-serif" font-size="16" font-weight="800" fill="#0F172A" letter-spacing="-0.4">SMARTNET</text>
  <text x="52" y="38" font-family="system-ui, -apple-system, sans-serif" font-size="10.5" font-weight="600" fill="#4F46E5" letter-spacing="1.6">INFORMATICS</text>
</svg>
SVG;
        $disk->put('cms/brand/logo-light.svg', $logoLight);

        // Brand Logo (Dark background / Footer)
        $logoDark = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 220 48" fill="none">
  <defs>
    <linearGradient id="snGradDark" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#6366F1"/>
      <stop offset="100%" stop-color="#22D3EE"/>
    </linearGradient>
  </defs>
  <rect x="2" y="4" width="40" height="40" rx="11" fill="url(#snGradDark)"/>
  <path d="M14 25.5L20 19.5L25 24.5L32 16.5" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="32" cy="16.5" r="2.5" fill="#FFFFFF"/>
  <path d="M14 31.5H30" stroke="#A5F3FC" stroke-width="2.2" stroke-linecap="round"/>
  <text x="52" y="24" font-family="system-ui, -apple-system, sans-serif" font-size="16" font-weight="800" fill="#FFFFFF" letter-spacing="-0.4">SMARTNET</text>
  <text x="52" y="38" font-family="system-ui, -apple-system, sans-serif" font-size="10.5" font-weight="600" fill="#38BDF8" letter-spacing="1.6">INFORMATICS</text>
</svg>
SVG;
        $disk->put('cms/brand/logo-dark.svg', $logoDark);

        // Favicon
        $favicon = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none">
  <defs>
    <linearGradient id="favG" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#4F46E5"/>
      <stop offset="100%" stop-color="#06B6D4"/>
    </linearGradient>
  </defs>
  <rect width="48" height="48" rx="12" fill="url(#favG)"/>
  <path d="M13 27L20 20L26 26L35 16" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="35" cy="16" r="3" fill="#FFFFFF"/>
</svg>
SVG;
        $disk->put('cms/brand/favicon.svg', $favicon);

        // Helper to generate rich modern tech SVG illustrations
        $makeCardVisual = function (string $title, string $subtitle, string $c1, string $c2, string $badge = 'ENTERPRISE') {
            $t = htmlspecialchars($title, ENT_XML1);
            $s = htmlspecialchars($subtitle, ENT_XML1);
            $b = htmlspecialchars($badge, ENT_XML1);
            return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 960 600" fill="none">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="960" y2="600" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#0F172A"/>
      <stop offset="55%" stop-color="#1E1B4B"/>
      <stop offset="100%" stop-color="#0F172A"/>
    </linearGradient>
    <linearGradient id="acc" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
    <radialGradient id="glow1" cx="75%" cy="25%" r="55%">
      <stop offset="0%" stop-color="{$c1}" stop-opacity="0.35"/>
      <stop offset="100%" stop-color="{$c1}" stop-opacity="0"/>
    </radialGradient>
    <radialGradient id="glow2" cx="20%" cy="80%" r="50%">
      <stop offset="0%" stop-color="{$c2}" stop-opacity="0.28"/>
      <stop offset="100%" stop-color="{$c2}" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="960" height="600" fill="url(#bg)"/>
  <rect width="960" height="600" fill="url(#glow1)"/>
  <rect width="960" height="600" fill="url(#glow2)"/>
  <g opacity="0.14" stroke="#94A3B8" stroke-width="1">
    <path d="M0 100H960M0 200H960M0 300H960M0 400H960M0 500H960"/>
    <path d="M120 0V600M240 0V600M360 0V600M480 0V600M600 0V600M720 0V600M840 0V600"/>
  </g>
  <rect x="64" y="64" width="832" height="472" rx="28" fill="#0F172A" fill-opacity="0.65" stroke="#FFFFFF" stroke-opacity="0.12" stroke-width="1.5"/>
  <rect x="96" y="96" width="160" height="32" rx="16" fill="url(#acc)" fill-opacity="0.2" stroke="{$c2}" stroke-opacity="0.5"/>
  <text x="176" y="117" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12" font-weight="700" fill="#E0F2FE" letter-spacing="1.8">{$b}</text>

  <!-- Abstract UI Mockup Cards -->
  <rect x="520" y="110" width="336" height="220" rx="18" fill="#1E293B" fill-opacity="0.9" stroke="#FFFFFF" stroke-opacity="0.12"/>
  <circle cx="548" cy="136" r="5" fill="#F43F5E"/>
  <circle cx="566" cy="136" r="5" fill="#F59E0B"/>
  <circle cx="584" cy="136" r="5" fill="#10B981"/>
  <rect x="544" y="162" width="140" height="14" rx="7" fill="url(#acc)"/>
  <rect x="544" y="188" width="276" height="10" rx="5" fill="#475569"/>
  <rect x="544" y="208" width="220" height="10" rx="5" fill="#334155"/>
  <rect x="544" y="242" width="84" height="62" rx="12" fill="{$c1}" fill-opacity="0.22" stroke="{$c1}" stroke-opacity="0.5"/>
  <rect x="642" y="242" width="84" height="62" rx="12" fill="{$c2}" fill-opacity="0.22" stroke="{$c2}" stroke-opacity="0.5"/>
  <rect x="740" y="242" width="84" height="62" rx="12" fill="#334155" fill-opacity="0.6" stroke="#94A3B8" stroke-opacity="0.3"/>

  <!-- Bottom Floating Graph Card -->
  <rect x="560" y="352" width="296" height="144" rx="18" fill="#1E293B" fill-opacity="0.9" stroke="#FFFFFF" stroke-opacity="0.12"/>
  <path d="M590 456L640 420L690 434L745 386L820 402" stroke="url(#acc)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="745" cy="386" r="6" fill="{$c2}"/>
  <circle cx="820" cy="402" r="6" fill="{$c1}"/>

  <text x="96" y="240" font-family="system-ui, sans-serif" font-size="38" font-weight="800" fill="#FFFFFF">{$t}</text>
  <text x="96" y="286" font-family="system-ui, sans-serif" font-size="18" font-weight="500" fill="#CBD5E1">{$s}</text>
  <rect x="96" y="330" width="180" height="44" rx="12" fill="url(#acc)"/>
  <text x="186" y="357" text-anchor="middle" font-family="system-ui, sans-serif" font-size="14" font-weight="700" fill="#FFFFFF">Smartnet Architecture</text>
  <circle cx="112" cy="444" r="18" fill="{$c1}" fill-opacity="0.3" stroke="{$c1}"/>
  <circle cx="158" cy="444" r="18" fill="{$c2}" fill-opacity="0.3" stroke="{$c2}"/>
  <circle cx="204" cy="444" r="18" fill="#10B981" fill-opacity="0.25" stroke="#10B981"/>
  <text x="238" y="449" font-family="system-ui, sans-serif" font-size="14" font-weight="600" fill="#94A3B8">99.99% SLA • ISO-Aligned Delivery</text>
</svg>
SVG;
        };

        $makeAvatar = function (string $initials, string $c1, string $c2) {
            return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" fill="none">
  <defs>
    <linearGradient id="av" x1="0" y1="0" x2="240" y2="240" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
  </defs>
  <rect width="240" height="240" rx="36" fill="url(#av)"/>
  <circle cx="120" cy="96" r="42" fill="#FFFFFF" fill-opacity="0.22"/>
  <path d="M52 212C52 174.445 82.4446 144 120 144C157.555 144 188 174.445 188 212" fill="#FFFFFF" fill-opacity="0.18"/>
  <text x="120" y="132" text-anchor="middle" font-family="system-ui, sans-serif" font-size="64" font-weight="800" fill="#FFFFFF">{$initials}</text>
</svg>
SVG;
        };

        // Page visuals
        $disk->put('cms/pages/home-hero.svg', $makeCardVisual('Smartnet Informatics', 'Cloud, Custom Web & Managed IT', '#4F46E5', '#06B6D4', 'NEXT-GEN IT'));
        $disk->put('cms/pages/home-about.svg', $makeCardVisual('Engineering Excellence', '10+ Years Delivering Reliable Systems', '#6366F1', '#10B981', 'TRUSTED PARTNER'));
        $disk->put('cms/pages/about-hero.svg', $makeCardVisual('About Smartnet', 'People, Process & Precision Technology', '#4F46E5', '#8B5CF6', 'OUR STORY'));
        $disk->put('cms/pages/services-hero.svg', $makeCardVisual('Our IT Services', 'Tailored End-to-End Digital Solutions', '#0284C7', '#06B6D4', 'SOLUTIONS'));
        $disk->put('cms/pages/gallery-hero.svg', $makeCardVisual('Project Showcase', 'Infrastructure, Apps & Deployments', '#4F46E5', '#EC4899', 'PORTFOLIO'));
        $disk->put('cms/pages/contact-hero.svg', $makeCardVisual('Connect With Us', '24/7 Solution Architects & Support', '#0EA5E9', '#10B981', 'CONTACT'));

        // Service visuals
        $servicesMedia = [
            'web-app' => ['Web & App Engineering', 'Laravel, APIs & Modern Frontends', '#4F46E5', '#06B6D4', 'SOFTWARE'],
            'cloud-devops' => ['Cloud & DevOps', 'AWS, Azure, CI/CD & Kubernetes', '#0284C7', '#38BDF8', 'CLOUD'],
            'cybersecurity' => ['Cybersecurity Audits', 'Zero-Trust, VAPT & Compliance', '#E11D48', '#F97316', 'SECURITY'],
            'managed-it' => ['Managed IT & NOC', '24/7 Monitoring & Infrastructure', '#059669', '#10B981', 'MANAGED IT'],
            'networking' => ['Enterprise Networking', 'SD-WAN, Fiber & Campus Wi-Fi', '#7C3AED', '#6366F1', 'NETWORK'],
            'data-ai' => ['Data & Automation', 'BI Dashboards & Workflow AI', '#D97706', '#F59E0B', 'ANALYTICS'],
        ];

        foreach ($servicesMedia as $slug => [$t, $s, $c1, $c2, $b]) {
            $disk->put("cms/services/{$slug}.svg", $makeCardVisual($t, $s, $c1, $c2, $b));
        }

        // Gallery visuals
        $galleryMedia = [
            'datacenter-rack' => ['Tier-3 Server Rack Deployment', 'Redundant Fiber & Power Architecture', '#4F46E5', '#06B6D4', 'INFRASTRUCTURE'],
            'erp-dashboard' => ['Enterprise ERP Web Portal', 'Built on Laravel 12 & Tailwind CSS', '#6366F1', '#8B5CF6', 'WEB PLATFORMS'],
            'noc-command' => ['24/7 NOC Command Center', 'Real-time Telemetry & Alerting', '#059669', '#14B8A6', 'OPERATIONS'],
            'cloud-migration' => ['Multi-Region Cloud Migration', 'Zero-Downtime Cutover Architecture', '#0284C7', '#38BDF8', 'CLOUD'],
            'campus-wifi' => ['Smart Campus Wi-Fi 6E Rollout', 'High-Density Enterprise Coverage', '#7C3AED', '#EC4899', 'NETWORKING'],
            'security-soc' => ['SOC Compliance & Audit', 'Endpoint Protection & SIEM', '#E11D48', '#F59E0B', 'SECURITY'],
        ];

        foreach ($galleryMedia as $name => [$t, $s, $c1, $c2, $b]) {
            $disk->put("cms/gallery/{$name}.svg", $makeCardVisual($t, $s, $c1, $c2, $b));
        }

        // Team avatars
        $disk->put('cms/team/arjun.svg', $makeAvatar('AM', '#4F46E5', '#06B6D4'));
        $disk->put('cms/team/fathima.svg', $makeAvatar('FN', '#7C3AED', '#EC4899'));
        $disk->put('cms/team/rahul.svg', $makeAvatar('RK', '#0284C7', '#10B981'));
        $disk->put('cms/team/sneha.svg', $makeAvatar('SV', '#D97706', '#F43F5E'));

        return [
            'logo_light' => $disk->exists('cms/brand/smartnet.png') ? 'cms/brand/smartnet.png' : 'cms/brand/logo-light.svg',
            'logo_dark' => $disk->exists('cms/brand/smartnet.png') ? 'cms/brand/smartnet.png' : 'cms/brand/logo-dark.svg',
            'favicon' => 'cms/brand/favicon.svg',
        ];
    }
}
