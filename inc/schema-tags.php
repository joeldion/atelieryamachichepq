<?php
/*
 * Generate Schema.org Tags
 */

add_action( 'wp_head', 'aypq_generate_schema_tags', 10 );

function aypq_generate_schema_tags() {
    
    if ( !is_singular() ) {
        return;
    }
    
    global $post;
    
    if ( !isset($post) || !is_object($post) ) {
        return;
    }
    
    $site = [
        'name' => get_bloginfo('name'),
        'url' => get_site_url(),
        'phone' => '+1-819-228-9461',
        'email' => 'yamachichepq@gmail.com',
        'logo' => get_site_url() . '/wp-content/uploads/2025/02/logo-atelier-yamachiche-pq.png',
        'image' => get_site_url() . '/wp-content/themes/aypq/assets/img/slides/slide-artisan-jean-noel.jpg'
    ];
    $post_data = [
        'url'            => get_permalink( $post ),
        'title'          => get_the_title( $post ),
        'description'    => get_the_excerpt( $post ),
        'date_published' => get_the_date( 'c', $post ),
        'date_modified'  => get_the_modified_date( 'c', $post ),
        'image'          => wp_get_attachment_metadata( get_post_thumbnail_id( $post ) ),
        'image_file'     => get_attached_file( get_post_thumbnail_id( $post ) ),
        'image_url'      => esc_url( get_the_post_thumbnail_url( $post, 'full' ) ),
        'post_type'      => get_post_type( $post )
    ];
    $schema = [
        "@context" => "https://schema.org",
        "@graph" => [
            [
                "@type" => "WebSite",
                "@id" => $site['url'] . "#/schema/WebSite",
                "url" => $site['url'],
                "name" => $site['name'],
                "inLanguage" => "fr",
                "publisher" => [
                    "@type" => "Organization",
                    "@id" => $site['url'] . "#/schema/Organization",
                    "name" => $site['name'],
                    "url" => $site['url'],
                    "sameAs" => [
                        'https://www.facebook.com/yamachichepq',
                        'https://www.instagram.com/yamachichepq'
                    ],
                    "description" => "Bienvenue à l'atelier Yamachiche P.Q., où l'artisanat rencontre l'innovation. L'artisan Jean Noël est spécialisé dans la reproduction de meubles antiques, ainsi que dans l'assemblage à tenons et mortaises.",
                    "logo" => [
                        "@type" => "ImageObject",
                        "url" => $site['logo'],
                        "contentUrl" => $site['logo'],
                        "width" => 793,
                        "height" => 250,
                        "contentSize" => 16013
                    ],
                    "address" => [
                        "@type" => "PostalAddress",
                        "streetAddress" => "511 Rue Ste Anne",
                        "addressLocality" => "Yamachiche",
                        "addressRegion" => "QC",
                        "postalCode" => "G0K 3L0",
                        "addressCountry" => "CA"
                    ],
                    "contactPoint" => [
                        "@type" => "ContactPoint",
                        "telephone" => $site['phone'],
                        "email" => $site['email'],
                        "contactType" => "Service à la clientèle",
                        "areaServed" => "CA",
                        "availableLanguage" => [ "fr", "en" ]
                    ]
                ]
            ]       
        ]
    ];

    if ( $post_data['post_type'] === 'page' ) {
        $schema['@graph'][] = [
            "@type" => "WebPage",
            "@id" => $post_data['url'],
            "url" => $post_data['url'],
            "name" => $post_data['title'],
            "description" => $post_data['description'],
            "inLanguage" => "fr",
            "isPartOf" => ["@id" => $site['url'] . "#/schema/WebSite"],
            "image" => $post_data['image_url'],
            "breadcrumb" => [
                "@type" => "BreadcrumbList",
                "@id" => $site['url'] . "#/schema/BreadcrumbList",
                "itemListElement" => [
                    [
                        "@type" => "ListItem",
                        "position" => 1,
                        "item" => $site['url'],
                        "name" => "Accueil"
                    ],
                    [
                        "@type" => "ListItem",
                        "position" => 2,
                        "item" => $post_data['url'],
                        "name" => $post_data['title']
                    ]
                ]
            ],
            "datePublished" => $post_data['date_published'],
            "dateModified" => $post_data['date_modified']
        ];
        error_log('Generated schema for page: ' . $post->ID . ' - ' . get_the_title($post));
    }

    if ( $post_data['post_type'] === 'product' ) {

        $schema['@graph'][] = [
            "@type" => "Product",
            "@id" => $post_data['url'],
            "url" => $post_data['url'],
            "name" => $post_data['title'],
            "description" => $post_data['description'],
            "image" => $post_data['image_url'],
            "potentialAction" => [
                "@type" => "ReadAction",
                "target" => $post_data['url']
            ]
        ];
        error_log('Generated schema for product: ' . $post->ID . ' - ' . get_the_title($post));

    }

    echo '<!-- Schema tags generated at: ' . date('Y-m-d H:i:s') . ' -->';
    echo '<script type="application/ld+json">' . json_encode( $schema ) . '</script>';
   // echo '<script>console.log(' . json_encode( $schema ) . ');</script>';

}   