<?php

namespace App\Support;

/**
 * A human-readable catalogue of every block type: what it's for, the meta keys it
 * understands, and an example you can drop straight into the JSON editor.
 *
 * This is the source of truth behind the admin "Block reference" page and the inline
 * help in the block editor. When you add a new blocks/_{type}.blade.php partial, add
 * an entry here so the team can discover and use it.
 */
class BlockRegistry
{
    /**
     * Every block, keyed by block_type.
     *
     * @return array<string, array{label: string, category: string, description: string, fields: array<string, string>, example: array<string, mixed>}>
     */
    public static function all(): array
    {
        return [
            'hero' => [
                'label' => 'Hero',
                'category' => 'Headers',
                'description' => 'Large opening banner with a headline, sub-text and up to two buttons. Use it at the top of landing and home pages.',
                'fields' => [
                    'heading' => 'Main headline.',
                    'subheading' => 'Supporting line under the headline.',
                    'alignment' => '"center" or "left".',
                    'primary_button' => 'Object: {label, url}.',
                    'secondary_button' => 'Object: {label, url}.',
                ],
                'example' => [
                    'heading' => 'We Build Websites That Grow Your Business',
                    'subheading' => 'Custom web apps, business sites and e-commerce stores.',
                    'alignment' => 'center',
                    'primary_button' => ['label' => 'Get a Free Quote', 'url' => '/contact'],
                    'secondary_button' => ['label' => 'View Our Work', 'url' => '/portfolio'],
                ],
            ],
            'page_header' => [
                'label' => 'Page header',
                'category' => 'Headers',
                'description' => 'A compact title band for interior pages (About, Process, etc.).',
                'fields' => [
                    'heading' => 'Page title.',
                    'subheading' => 'Optional supporting line.',
                ],
                'example' => [
                    'heading' => 'About Webreca Technologies',
                    'subheading' => 'A Delhi-based team building web products that perform.',
                ],
            ],
            'rich_text' => [
                'label' => 'Rich text',
                'category' => 'Content',
                'description' => 'A single prose column of HTML. Used for policy/terms/about copy. Put <img> tags between paragraphs to place images inline — they render responsively.',
                'fields' => [
                    'heading' => 'Optional section heading.',
                    'body' => 'HTML content (authored in admin). May include <img>, headings, lists, and blockquotes.',
                ],
                'example' => [
                    'heading' => 'Our Story',
                    'body' => '<p>Tell your story here.</p><img src="/storage/seed/cover-our-story.svg" alt="Our team"><p>Continue below the image.</p>',
                ],
            ],
            'image' => [
                'label' => 'Image',
                'category' => 'Content',
                'description' => 'A standalone image to drop between other blocks (e.g. between two rich-text sections on About or Terms). Optional caption and width.',
                'fields' => [
                    'image' => 'Storage path of the image (set in the Content image panel).',
                    'image_alt' => 'Alt text for the image.',
                    'caption' => 'Optional caption shown under the image.',
                    'width' => 'prose | wide | full.',
                ],
                'example' => [
                    'caption' => 'Our team at work.',
                    'width' => 'wide',
                ],
            ],
            'service_grid' => [
                'label' => 'Service grid',
                'category' => 'Content',
                'description' => 'Cards of services pulled from the Services module. Great for the home page “what we do”.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'subheading' => 'Supporting line.',
                    'featured_only' => 'true to show only featured services.',
                    'limit' => 'Max number of cards.',
                    'columns' => '2, 3 or 4.',
                ],
                'example' => [
                    'heading' => 'What We Do',
                    'subheading' => 'End-to-end web development under one roof',
                    'featured_only' => true,
                    'limit' => 6,
                    'columns' => 3,
                ],
            ],
            'service_tabs' => [
                'label' => 'Service tabs',
                'category' => 'Content',
                'description' => 'The services catalogue as tabs — one tab per parent service, its children listed in the panel.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'subheading' => 'Supporting line.',
                ],
                'example' => ['heading' => 'What We Offer'],
            ],
            'portfolio_grid' => [
                'label' => 'Portfolio grid',
                'category' => 'Content',
                'description' => 'Filterable grid of case studies from the Portfolio module.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'subheading' => 'Supporting line.',
                    'featured_only' => 'true to show only featured case studies.',
                ],
                'example' => ['heading' => 'Case Studies'],
            ],
            'post_list' => [
                'label' => 'Post list',
                'category' => 'Content',
                'description' => 'Grid of published blog posts from the Blog module.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'subheading' => 'Supporting line.',
                    'limit' => 'Max number of posts.',
                ],
                'example' => ['heading' => 'Latest Posts', 'limit' => 9],
            ],
            'job_list' => [
                'label' => 'Job list',
                'category' => 'Content',
                'description' => 'Open positions from the Careers module, with a friendly empty state.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'empty_message' => 'Shown when there are no open roles.',
                ],
                'example' => [
                    'heading' => 'Open Positions',
                    'empty_message' => 'No open roles right now — send your CV to hello@webreca.com.',
                ],
            ],
            'metric_banner' => [
                'label' => 'Metric banner',
                'category' => 'Highlights',
                'description' => 'A row of animated counters (projects, clients, years…). Counts up when scrolled into view.',
                'fields' => [
                    'metrics' => 'Array of {value, label}.',
                ],
                'example' => [
                    'background' => 'dark',
                    'metrics' => [
                        ['value' => '50+', 'label' => 'Projects Delivered'],
                        ['value' => '30+', 'label' => 'Happy Clients'],
                    ],
                ],
            ],
            'process_steps' => [
                'label' => 'Process steps',
                'category' => 'Highlights',
                'description' => 'Numbered steps describing how you work. Each step can show an image instead of its number.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'steps' => 'Array of {title, text, image?}. image is a Storage path.',
                ],
                'example' => [
                    'heading' => 'How We Work',
                    'steps' => [
                        ['title' => 'Discovery', 'text' => 'We understand your goals first.'],
                        ['title' => 'Design', 'text' => 'Wireframes you approve before we build.'],
                    ],
                ],
            ],
            'value_grid' => [
                'label' => 'Value grid',
                'category' => 'Highlights',
                'description' => 'Cards of company values or selling points. Each card can show an icon image.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'values' => 'Array of {title, text, image?}. image is a Storage path.',
                ],
                'example' => [
                    'heading' => 'What We Stand For',
                    'values' => [
                        ['title' => 'Craftsmanship', 'text' => 'Clean, maintainable code.'],
                        ['title' => 'Transparency', 'text' => 'Honest timelines, weekly updates.'],
                    ],
                ],
            ],
            'team_grid' => [
                'label' => 'Team grid',
                'category' => 'Highlights',
                'description' => 'Team member cards. A member without a photo shows their initials.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'members' => 'Array of {name, role, photo?}. photo is a Storage path.',
                ],
                'example' => [
                    'heading' => 'Meet the Team',
                    'members' => [
                        ['name' => 'Aarav Gupta', 'role' => 'Founder & Lead Developer'],
                        ['name' => 'Isha Rao', 'role' => 'Frontend Engineer'],
                    ],
                ],
            ],
            'testimonial_grid' => [
                'label' => 'Testimonial grid',
                'category' => 'Highlights',
                'description' => 'Client quotes. Each testimonial can show a photo, otherwise the person’s initials.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'testimonials' => 'Array of {quote, name, role, photo?}.',
                ],
                'example' => [
                    'heading' => 'What Our Clients Say',
                    'testimonials' => [
                        ['quote' => 'Our enquiries doubled in three months.', 'name' => 'Client Name', 'role' => 'Founder, Company'],
                    ],
                ],
            ],
            'tech_stack_marquee' => [
                'label' => 'Tech stack marquee',
                'category' => 'Highlights',
                'description' => 'A scrolling ribbon of technology tags from the Tags module.',
                'fields' => [
                    'heading' => 'Section heading.',
                    'tag_group' => 'Which tag group to show (default "technology").',
                ],
                'example' => ['heading' => 'Technologies We Work With', 'tag_group' => 'technology'],
            ],
            'cta_band' => [
                'label' => 'Call-to-action band',
                'category' => 'Conversion',
                'description' => 'A bold band with a heading and a button, optionally a WhatsApp button. Use before the footer.',
                'fields' => [
                    'heading' => 'The prompt.',
                    'subheading' => 'Supporting line.',
                    'button' => 'Object: {label, url}.',
                    'show_whatsapp' => 'true to add a WhatsApp button.',
                ],
                'example' => [
                    'background' => 'dark',
                    'heading' => 'Have a project in mind?',
                    'subheading' => 'Get a free consultation within 24 hours.',
                    'button' => ['label' => 'Start Your Project', 'url' => '/contact'],
                    'show_whatsapp' => true,
                ],
            ],
            'quote_form' => [
                'label' => 'Quote form',
                'category' => 'Conversion',
                'description' => 'The lead-capture form. Submissions land in the Inquiries inbox and notify by email.',
                'fields' => [
                    'heading' => 'Form heading.',
                    'budget_ranges' => 'Array of budget option labels.',
                    'timeline_options' => 'Array of timeline option labels.',
                    'show_service_checkboxes' => 'true to list services as checkboxes.',
                    'success_message' => 'Shown after a successful submit.',
                ],
                'example' => [
                    'heading' => 'Request a Free Quote',
                    'budget_ranges' => ['Under ₹50,000', '₹50,000 – ₹1,50,000', '₹1,50,000+'],
                    'timeline_options' => ['ASAP', 'Within 1 month', 'Just exploring'],
                    'show_service_checkboxes' => true,
                    'success_message' => 'Thank you! We will contact you within 24 hours.',
                ],
            ],
            'contact_channels' => [
                'label' => 'Contact channels',
                'category' => 'Conversion',
                'description' => 'Phone, WhatsApp, email, address and hours — all read from Settings → Contact. No content needed.',
                'fields' => [
                    'heading' => 'Optional section heading.',
                ],
                'example' => ['heading' => 'Other Ways to Reach Us'],
            ],
            'map_embed' => [
                'label' => 'Map embed',
                'category' => 'Conversion',
                'description' => 'A lazy-loaded Google Map. The embed URL comes from Settings → Contact → Google Maps embed.',
                'fields' => [],
                'example' => [],
            ],
        ];
    }

    /**
     * The shared fields every block understands (set from the editor's Appearance and
     * Content image panels), on top of its own meta.
     *
     * @return array<string, string>
     */
    public static function appearanceFields(): array
    {
        return [
            'image' => 'Storage path of an image shown inside the block.',
            'image_alt' => 'Alt text for the content image.',
            'background_color' => 'Hex colour for the block background, e.g. #0B1F3A.',
            'text_color' => 'Hex colour for the block’s text.',
            'accent_color' => 'Hex colour for buttons/links inside the block.',
            'background_image' => 'Storage path of an image to sit behind the block.',
        ];
    }
}
