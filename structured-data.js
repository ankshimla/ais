// Structured Data (Schema.org JSON-LD) for Gary's Tech Hub
// Auto-injected based on current page
(function () {
    'use strict';

    const page = window.location.pathname.split('/').pop() || 'index.html';

    const baseSchema = {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "@id": "https://garystechhub.ie/#business",
        "name": "Gary's Tech Hub",
        "description": "Phone repairs, computer repairs, broadband setup, AI solutions, and tech accessories in Killiney Shopping Centre, Dublin, Ireland.",
        "url": "https://garystechhub.ie",
        "telephone": "+353-1-588-1787",
        "email": "info@garystechhub.ie",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Unit 12, Killiney Shopping Centre",
            "addressLocality": "Killiney",
            "addressRegion": "Co. Dublin",
            "postalCode": "A96 DP22",
            "addressCountry": "IE"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 53.2583,
            "longitude": -6.1064
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
                "opens": "09:00",
                "closes": "18:00"
            }
        ],
        "priceRange": "€€",
        "currenciesAccepted": "EUR",
        "paymentAccepted": "Cash, Credit Card, Debit Card",
        "sameAs": [
            "https://www.facebook.com/garystechhub",
            "https://www.instagram.com/garystechhub",
            "https://www.tiktok.com/@garystechhub",
            "https://www.youtube.com/@garystechhub",
            "https://www.linkedin.com/company/garystechhub",
            "https://x.com/garystechhub"
        ],
        "image": "https://garystechhub.ie/images/Garystechhub.jpg.png",
        "areaServed": {
            "@type": "GeoCircle",
            "geoMidpoint": {
                "@type": "GeoCoordinates",
                "latitude": 53.2583,
                "longitude": -6.1064
            },
            "geoRadius": "20000"
        },
        "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Tech Repair Services",
            "itemListElement": [
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Phone Repairs",
                        "description": "Screen replacements, battery swaps, charging port repairs for iPhone, Samsung, and more."
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Computer Repairs",
                        "description": "Laptop and desktop repairs for Mac, Windows, and Linux. Hardware upgrades, virus removal, data recovery."
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "Broadband & WiFi Setup",
                        "description": "Home and business network solutions. Mesh WiFi, router configuration, speed optimisation."
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "AI Solutions",
                        "description": "Smart home setup, AI productivity tools, and automation consulting."
                    }
                }
            ]
        }
    };

    const schemas = [];

    // Always include the business schema on all pages
    schemas.push(baseSchema);

    // Page-specific schemas
    if (page === 'index.html' || page === '' || page === '/') {
        schemas.push({
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Gary's Tech Hub",
            "url": "https://garystechhub.ie",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "https://garystechhub.ie/?q={search_term_string}",
                "query-input": "required name=search_term_string"
            }
        });
    }

    if (page === 'blog-iphone-battery.html') {
        schemas.push({
            "@context": "https://schema.org",
            "@type": "BlogPosting",
            "headline": "5 Signs Your iPhone Battery Needs Replacing",
            "description": "Learn when it's time for a battery swap and how to extend your iPhone's battery life.",
            "datePublished": "2026-03-10",
            "dateModified": "2026-03-16",
            "author": {
                "@type": "Organization",
                "name": "Gary's Tech Hub"
            },
            "publisher": {
                "@type": "Organization",
                "name": "Gary's Tech Hub",
                "url": "https://garystechhub.ie"
            },
            "mainEntityOfPage": "https://garystechhub.ie/blog-iphone-battery.html"
        });
    }

    if (page === 'faq.html') {
        schemas.push({
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "How long do phone repairs take?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Most phone repairs are completed same-day, often within 30-60 minutes while you wait."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do you offer a warranty on repairs?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes, all our repairs come with a warranty. Screen replacements and battery swaps include a 6-month warranty."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Where is Gary's Tech Hub located?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "We're in Unit 12, Killiney Shopping Centre, Killiney, Co. Dublin, A96 DP22. Open Monday to Saturday, 9am to 6pm."
                    }
                }
            ]
        });
    }

    // Inject all schemas
    schemas.forEach(function (schema) {
        var script = document.createElement('script');
        script.type = 'application/ld+json';
        script.textContent = JSON.stringify(schema);
        document.head.appendChild(script);
    });
})();
