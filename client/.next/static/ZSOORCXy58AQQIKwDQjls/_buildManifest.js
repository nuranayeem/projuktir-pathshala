self.__BUILD_MANIFEST = {
  "__rewrites": {
    "afterFiles": [],
    "beforeFiles": [
      {
        "source": "/:page(ppi-admin|admin|instructor|student|site-door|site-language|license|login|logout|register|forgot-password|reset-password|two-factor-challenge|user|email|payment|enrollment|coupons|subscriptions|bundles|events|verify-certificate|become-instructor|instructors|testimonials|faq|pages|terms-conditions|newsletter|sanctum|cron|storage|assets|packages|themes|OneSignalSDKWorker.js)"
      },
      {
        "source": "/:page(ppi-admin|admin|instructor|student|site-door|site-language|license|login|logout|register|forgot-password|reset-password|two-factor-challenge|user|email|payment|enrollment|coupons|subscriptions|bundles|events|verify-certificate|become-instructor|instructors|testimonials|faq|pages|terms-conditions|newsletter|sanctum|cron|storage|assets|packages|themes|OneSignalSDKWorker.js)/:path+"
      },
      {
        "source": "/courses/:id/checkout"
      },
      {
        "source": "/courses/:id/reviews"
      },
      {
        "source": "/courses/:id/reviews/:path+"
      },
      {
        "source": "/api/:part((?!(?:admin|content|account|comments|messages|orders|registrations|subscribers|docs)(?:/|$)).+)"
      },
      {
        "source": "/api/messages/:path+"
      },
      {
        "has": [
          {
            "type": "header",
            "key": "authorization"
          }
        ],
        "source": "/api/messages"
      },
      {
        "source": "/api/:path*"
      },
      {
        "source": "/uploads/:path*"
      },
      {
        "source": "/robots.txt"
      },
      {
        "source": "/sitemap.xml"
      },
      {
        "source": "/favicon.ico",
        "destination": "/images/logo.png"
      },
      {
        "has": [
          {
            "type": "header",
            "key": "next-url",
            "value": "/.*"
          }
        ],
        "source": "/seminars/:nxtPid",
        "destination": "/(.)seminars/:nxtPid"
      }
    ],
    "fallback": []
  },
  "sortedPages": [
    "/_app",
    "/_error"
  ]
};self.__BUILD_MANIFEST_CB && self.__BUILD_MANIFEST_CB()