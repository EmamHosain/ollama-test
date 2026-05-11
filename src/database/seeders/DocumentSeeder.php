<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Document;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [

            // =========================
            // COMPANY OVERVIEW
            // =========================
            [
                'title' => 'About Visual i',
                'content' => 'Visual i, also known as VisualIWeb, is an AI-powered digital marketing agency founded in 2012. The company specializes in digital marketing, SEO, PR, graphic design, cyber security, enterprise solutions, mobile apps, software development, and website development.',
                'source' => 'website',
                'type' => 'about',
                'chunk_index' => 1,
            ],

            [
                'title' => 'Company Certifications',
                'content' => 'Visual i is BASIS-certified, ISO 9001:2015 certified, Google Certified, AWS Certified, Microsoft Azure Certified, and a Joint-Stock Company Registered organization.',
                'source' => 'website',
                'type' => 'certification',
                'chunk_index' => 2,
            ],

            [
                'title' => 'Parent Company',
                'content' => 'Visual i operates under Nabir Group of Companies and delivers AI-powered digital solutions for businesses worldwide.',
                'source' => 'website',
                'type' => 'company',
                'chunk_index' => 3,
            ],

            // =========================
            // MISSION & VISION
            // =========================
            [
                'title' => 'Visual i Mission',
                'content' => 'The mission of Visual i is to empower businesses worldwide by integrating advanced AI technology with innovative digital marketing strategies and delivering measurable results in SEO, PR, cybersecurity, website development, and digital growth.',
                'source' => 'website',
                'type' => 'mission',
                'chunk_index' => 4,
            ],

            [
                'title' => 'Visual i Vision',
                'content' => 'Visual i aims to become a globally recognized leader in AI-powered digital marketing and technology solutions by leveraging innovation, collaboration, transparency, and data-driven strategies.',
                'source' => 'website',
                'type' => 'vision',
                'chunk_index' => 5,
            ],

            // =========================
            // CONTACT INFORMATION
            // =========================
            [
                'title' => 'Visual i UK Office',
                'content' => 'Visual i head office is located at 182 Cranbrook Road, Ilford, London, IG1 4LX, United Kingdom. Contact number: +44 0208-554-8411.',
                'source' => 'website',
                'type' => 'contact',
                'chunk_index' => 6,
            ],

            [
                'title' => 'Visual i Bangladesh Office',
                'content' => 'Visual i Bangladesh office is located at House # 3, Road # 2/2, Banani, Dhaka-1213, Bangladesh. Contact email: hello@visualiweb.com and phone: +88 0189-600-6896.',
                'source' => 'website',
                'type' => 'contact',
                'chunk_index' => 7,
            ],

            // =========================
            // DIGITAL MARKETING
            // =========================
            [
                'title' => 'Digital Marketing Service',
                'content' => 'Visual i provides digital marketing services including email marketing, product marketing, brand strategy, affiliate marketing, PPC advertising, social media marketing, and influencer marketing.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 8,
            ],

            [
                'title' => 'Digital Marketing Benefits',
                'content' => 'Visual i digital marketing solutions help businesses increase online visibility, drive targeted traffic, improve conversions, analyze customer behavior, and achieve sustainable business growth.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 9,
            ],

            // =========================
            // SEO
            // =========================
            [
                'title' => 'SEO Services',
                'content' => 'Visual i provides SEO services including keyword research, on-page SEO, off-page SEO, technical SEO, local SEO, e-commerce SEO, mobile SEO, international SEO, and video SEO.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 10,
            ],

            [
                'title' => 'SEO Benefits',
                'content' => 'Visual i SEO services improve search engine rankings, increase organic traffic, optimize Google My Business profiles, and deliver long-term sustainable growth using ethical white-hat SEO practices.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 11,
            ],

            [
                'title' => 'Free SEO Audit',
                'content' => 'Visual i offers free SEO audits to analyze website performance, identify ranking opportunities, and improve user experience.',
                'source' => 'website',
                'type' => 'seo',
                'chunk_index' => 12,
            ],

            // =========================
            // PR SERVICE
            // =========================
            [
                'title' => 'PR Service',
                'content' => 'Visual i provides PR and branding services to help businesses build a positive public image, manage media relations, and strengthen brand credibility.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 13,
            ],

            // =========================
            // GRAPHICS DESIGN
            // =========================
            [
                'title' => 'Graphic Design Service',
                'content' => 'Visual i provides creative graphic design services including branding, UI/UX design, animations, and marketing materials to create engaging and visually appealing brand experiences.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 14,
            ],

            // =========================
            // CYBER SECURITY
            // =========================
            [
                'title' => 'Cyber Security Service',
                'content' => 'Visual i provides cybersecurity solutions including threat detection, data protection, security audits, and 24/7 monitoring to protect business systems and confidential data.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 15,
            ],

            // =========================
            // ENTERPRISE SOLUTIONS
            // =========================
            [
                'title' => 'Enterprise Solutions',
                'content' => 'Visual i develops enterprise-level digital solutions that help organizations streamline operations, integrate systems, and accelerate digital transformation.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 16,
            ],

            // =========================
            // MOBILE APP DEVELOPMENT
            // =========================
            [
                'title' => 'Mobile App Development',
                'content' => 'Visual i develops custom mobile applications for iOS and Android platforms including planning, UI/UX design, development, testing, and deployment.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 17,
            ],

            // =========================
            // SOFTWARE DEVELOPMENT
            // =========================
            [
                'title' => 'Software Development',
                'content' => 'Visual i builds scalable and high-performance software solutions using modern technologies and frameworks to solve business challenges.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 18,
            ],

            // =========================
            // WEBSITE DEVELOPMENT
            // =========================
            [
                'title' => 'Website Development Service',
                'content' => 'Visual i provides custom web development, e-commerce website development, front-end development, back-end development, CMS development, website optimization, maintenance, hosting, deployment, and migration services.',
                'source' => 'website',
                'type' => 'service',
                'chunk_index' => 19,
            ],

            [
                'title' => 'Website Development Technologies',
                'content' => 'Visual i uses HTML, CSS, React.js, Vue.js, Laravel, PHP, and Node.js for modern website and application development.',
                'source' => 'website',
                'type' => 'technology',
                'chunk_index' => 20,
            ],

            // =========================
            // COMPANY VALUES
            // =========================
            [
                'title' => 'Business Growth Focus',
                'content' => 'Visual i focuses on ROI-oriented strategies, responsive design, creative experiences, data protection, and conversion optimization to help businesses grow online.',
                'source' => 'website',
                'type' => 'value',
                'chunk_index' => 21,
            ],

            // =========================
            // WORKING PROCESS
            // =========================
            [
                'title' => 'Working Process',
                'content' => 'Visual i follows a four-step working process including planning and sketching, design and development, digital consulting, and user experience testing.',
                'source' => 'website',
                'type' => 'process',
                'chunk_index' => 22,
            ],

            // =========================
            // PORTFOLIO
            // =========================
            [
                'title' => 'Fiber @ Home Project',
                'content' => 'Visual i developed the Fiber @ Home website project and delivered the project within the committed timeline with proactive support and responsive communication.',
                'source' => 'website',
                'type' => 'portfolio',
                'chunk_index' => 23,
            ],

            [
                'title' => 'Crown Banqueting Suite Project',
                'content' => 'Visual i provided SEO and digital marketing services for Crown Banqueting Suite in the United Kingdom.',
                'source' => 'website',
                'type' => 'portfolio',
                'chunk_index' => 24,
            ],

            [
                'title' => 'Northsouth Group Project',
                'content' => 'Visual i delivered a clean, responsive, and user-friendly website for Northsouth Group with excellent communication and proactive support.',
                'source' => 'website',
                'type' => 'portfolio',
                'chunk_index' => 25,
            ],

            // =========================
            // TESTIMONIALS
            // =========================
            [
                'title' => 'Client Testimonials',
                'content' => 'Clients praised Visual i for professionalism, timely project delivery, responsive communication, proactive support, modern UI/UX, and technical expertise.',
                'source' => 'website',
                'type' => 'testimonial',
                'chunk_index' => 26,
            ],

            // =========================
            // FAQ
            // =========================
            [
                'title' => 'Why Hire Visual i',
                'content' => 'Visual i helps businesses with SEO, social media marketing, advertising, digital branding, and website optimization while providing expert guidance and measurable results.',
                'source' => 'website',
                'type' => 'faq',
                'chunk_index' => 27,
            ],

            [
                'title' => 'SEO Timeline',
                'content' => 'Visual i explains that SEO is an ongoing process and noticeable improvements in rankings and traffic generally appear within a few months.',
                'source' => 'website',
                'type' => 'faq',
                'chunk_index' => 28,
            ],

            // =========================
            // SOCIAL MEDIA
            // =========================
            [
                'title' => 'Visual i Social Media',
                'content' => 'Visual i is active on LinkedIn, Facebook, Twitter/X, Instagram, and YouTube to share company updates, marketing insights, and portfolio showcases.',
                'source' => 'website',
                'type' => 'social',
                'chunk_index' => 29,
            ],

        ];

        foreach ($documents as $doc) {
            Document::create([
                'title' => $doc['title'],
                'content' => $doc['content'],
                'embedding' => '', // will be generated later
                'source' => $doc['source'],
                'type' => $doc['type'],
                'chunk_index' => $doc['chunk_index'],
            ]);
        }
    }
}
