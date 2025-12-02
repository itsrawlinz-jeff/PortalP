<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* journal3/template/common/header.twig */
class __TwigTemplate_ac9d3cd1204ffea9d76e52f46781862d extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        if ( !array_key_exists("j3", $context)) {
            // line 2
            echo "  <style>
    body {
      display: none !important;
    }
  </style>
  <script>
    window.location = 'index.php?route=journal3/startup/error';
  </script>
";
        }
        // line 11
        echo "<!DOCTYPE html>
<html dir=\"";
        // line 12
        echo ($context["direction"] ?? null);
        echo "\" lang=\"";
        echo ($context["lang"] ?? null);
        echo "\" class=\"";
        echo twig_join_filter(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 12), "getClasses", [], "method", false, false, false, 12), " ");
        echo "\" data-jb=\"";
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "constant", ["JOURNAL3_BUILD"], "method", false, false, false, 12);
        echo "\" data-jv=\"";
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "constant", ["JOURNAL3_VERSION"], "method", false, false, false, 12);
        echo "\" data-ov=\"";
        echo twig_constant("VERSION");
        echo "\">
<head typeof=\"og:website\">
<meta charset=\"UTF-8\" />
<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
<meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
<meta name=\"theme-color\" content=\"#0c7a77\">
<title>";
        // line 18
        echo ($context["title"] ?? null);
        echo "</title>
<base href=\"";
        // line 19
        echo ($context["base"] ?? null);
        echo "\" />
<link rel=\"preload\" href=\"";
        // line 20
        echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 20), "get", ["icons_preload_url"], "method", false, false, false, 20);
        echo "\" as=\"font\" crossorigin>
";
        // line 22
        $context["social_image"] = (($context["base"] ?? null) . "image/catalog/logo.png");
        // line 23
        echo "<meta property=\"og:title\" content=\"";
        echo ($context["title"] ?? null);
        echo "\"/>
<meta property=\"og:description\" content=\"";
        // line 24
        echo ((($context["description"] ?? null)) ?: (""));
        echo "\"/>
<meta property=\"og:url\" content=\"";
        // line 25
        echo ($context["base"] ?? null);
        echo "\"/>
<meta property=\"og:image\" content=\"";
        // line 26
        echo ($context["social_image"] ?? null);
        echo "\"/>
<meta property=\"og:type\" content=\"website\"/>
<meta name=\"twitter:card\" content=\"summary_large_image\"/>
<meta name=\"twitter:title\" content=\"";
        // line 29
        echo ($context["title"] ?? null);
        echo "\"/>
<meta name=\"twitter:description\" content=\"";
        // line 30
        echo ((($context["description"] ?? null)) ?: (""));
        echo "\"/>
<meta name=\"twitter:image\" content=\"";
        // line 31
        echo ($context["social_image"] ?? null);
        echo "\"/>
";
        // line 32
        $context["has_canonical"] = false;
        // line 33
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["links"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
            // line 34
            echo "  ";
            if ((twig_get_attribute($this->env, $this->source, $context["link"], "rel", [], "any", false, false, false, 34) == "canonical")) {
                // line 35
                echo "    ";
                $context["has_canonical"] = true;
                // line 36
                echo "  ";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['link'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 38
        if ( !($context["has_canonical"] ?? null)) {
            // line 39
            echo "<link rel=\"canonical\" href=\"";
            echo ($context["base"] ?? null);
            echo "\"/>
";
        }
        // line 42
        echo "<script type=\"application/ld+json\">
{
  \"@context\": \"https://schema.org\",
  \"@type\": [\"WebSite\", \"Pharmacy\", \"LocalBusiness\"],
  \"name\": \"Portal Pharmacy Kenya\",
  \"url\": \"https://portalpharmacy.ke/\",
  \"logo\": \"";
        // line 48
        echo ($context["social_image"] ?? null);
        echo "\",
  \"image\": \"";
        // line 49
        echo ($context["social_image"] ?? null);
        echo "\",
  \"telephone\": \"+254 712 345678\",
  \"email\": \"care@portalpharmacy.ke\",
  \"address\": {
    \"@type\": \"PostalAddress\",
    \"streetAddress\": \"Two Rivers Mall, Limuru Rd\",
    \"addressLocality\": \"Nairobi\",
    \"addressCountry\": \"KE\",
    \"postalCode\": \"00623\"
  },
  \"sameAs\": [
    \"https://www.instagram.com/portalpharmacy\",
    \"https://www.tiktok.com/@portalpharmacy\",
    \"https://www.youtube.com/@portalpharmacy\",
    \"https://www.facebook.com/portalpharmacy\",
    \"https://www.linkedin.com/company/portalpharmacy\"
  ],
  \"potentialAction\": {
    \"@type\": \"SearchAction\",
    \"target\": \"https://portalpharmacy.ke/index.php?route=product/search&search={search_term_string}\",
    \"query-input\": \"required name=search_term_string\"
  }
}
</script>
";
        // line 73
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 73), "hasFonts", [], "method", false, false, false, 73)) {
            // line 74
            echo "<link rel=\"preconnect\" href=\"https://fonts.googleapis.com/\" crossorigin>
<link rel=\"preconnect\" href=\"https://fonts.gstatic.com/\" crossorigin>
";
        }
        // line 77
        if (($context["description"] ?? null)) {
            // line 78
            echo "<meta name=\"description\" content=\"";
            echo ($context["description"] ?? null);
            echo "\" />
";
        }
        // line 80
        if (($context["keywords"] ?? null)) {
            // line 81
            echo "<meta name=\"keywords\" content=\"";
            echo ($context["keywords"] ?? null);
            echo "\" />
";
        }
        // line 83
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 83), "isPopup", [], "method", false, false, false, 83)) {
            // line 84
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/seo/meta_tags"], "method", false, false, false, 84));
            foreach ($context['_seq'] as $context["key"] => $context["tag"]) {
                // line 85
                echo "<meta ";
                echo twig_get_attribute($this->env, $this->source, $context["tag"], "type", [], "any", false, false, false, 85);
                echo "=\"";
                echo $context["key"];
                echo "\" content=\"";
                echo twig_get_attribute($this->env, $this->source, $context["tag"], "content", [], "any", false, false, false, 85);
                echo "\"/>
";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['key'], $context['tag'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        // line 88
        if (twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "constant", ["JOURNAL3_SENTRY_DSN_LOADER"], "method", false, false, false, 88)) {
            // line 89
            echo "<script src=\"";
            echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "constant", ["JOURNAL3_SENTRY_DSN_LOADER"], "method", false, false, false, 89);
            echo "\" crossorigin=\"anonymous\" ";
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 89), "get", ["performanceJSDefer"], "method", false, false, false, 89)) {
                echo " defer ";
            }
            echo "></script>
";
        }
        // line 91
        echo "<script>window['Journal'] = ";
        echo json_encode(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 91), "getJs", [], "method", false, false, false, 91));
        echo ";</script>
";
        // line 92
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 92), "isPopup", [], "method", false, false, false, 92)) {
            // line 93
            echo "<script>";
            echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/mql"], "method", false, false, false, 93);
            echo "</script>
";
        }
        // line 95
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 95), "hasFonts", [], "method", false, false, false, 95)) {
            // line 96
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 96), "get", ["performanceAsyncFontsStatus"], "method", false, false, false, 96)) {
                // line 97
                echo "<script>WebFontConfig = { google: { families: ";
                echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 97), "getFonts", [true], "method", false, false, false, 97);
                echo " } };</script>
<script src=\"https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js\" async></script>
";
            } else {
                // line 100
                echo "<link href=\"https://fonts.googleapis.com/css?family=";
                echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 100), "getFonts", [false], "method", false, false, false, 100);
                echo "\" type=\"text/css\" rel=\"stylesheet\"/>
";
            }
        }
        // line 103
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 103), "getStyles", [($context["styles"] ?? null)], "method", false, false, false, 103));
        foreach ($context['_seq'] as $context["_key"] => $context["style"]) {
            // line 104
            if (twig_get_attribute($this->env, $this->source, $context["style"], "content", [], "any", false, false, false, 104)) {
                // line 105
                echo "<style>";
                echo twig_get_attribute($this->env, $this->source, $context["style"], "content", [], "any", false, false, false, 105);
                echo "</style>
";
            } else {
                // line 107
                echo "<link href=\"";
                echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 107), "staticUrl", [twig_get_attribute($this->env, $this->source, $context["style"], "href", [], "any", false, false, false, 107), false], "method", false, false, false, 107);
                echo "\" type=\"text/css\" rel=\"";
                echo twig_get_attribute($this->env, $this->source, $context["style"], "rel", [], "any", false, false, false, 107);
                echo "\" media=\"all\" />
";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['style'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 110
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["links"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
            // line 111
            echo "<link href=\"";
            echo twig_get_attribute($this->env, $this->source, $context["link"], "href", [], "any", false, false, false, 111);
            echo "\" rel=\"";
            echo twig_get_attribute($this->env, $this->source, $context["link"], "rel", [], "any", false, false, false, 111);
            echo "\" />
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['link'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 113
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["analytics"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["analytic"]) {
            // line 114
            echo $context["analytic"];
            echo "
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['analytic'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 116
        echo "<style>
";
        // line 117
        echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 117), "getCss", [], "method", false, false, false, 117);
        echo "
</style>
";
        // line 119
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 119), "get", ["customCSS"], "method", false, false, false, 119)) {
            // line 120
            echo "<style>";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 120), "get", ["customCSS"], "method", false, false, false, 120);
            echo "</style>
";
        }
        // line 122
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 122), "getScripts", ["header", ($context["scripts"] ?? null)], "method", false, false, false, 122));
        foreach ($context['_seq'] as $context["_key"] => $context["script"]) {
            // line 123
            echo "<script src=\"";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 123), "staticUrl", [$context["script"], false], "method", false, false, false, 123);
            echo "\" ";
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 123), "get", ["performanceJSDefer"], "method", false, false, false, 123)) {
                echo " defer ";
            }
            echo "></script>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['script'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 125
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 125), "get", ["customCodeHeader"], "method", false, false, false, 125)) {
            // line 126
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 126), "get", ["customCodeHeader"], "method", false, false, false, 126);
            echo "
";
        }
        // line 129
        echo "<link rel=\"preconnect\" href=\"https://fonts.googleapis.com\" crossorigin>
<link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
<link href=\"https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap\" rel=\"stylesheet\">
<style>
  :root {
    --pp-font: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --pp-ink: #0a2233;
    --pp-subtle: #5a6a75;
    --pp-primary: #0c7a77;
    --pp-primary-soft: #e5f3f2;
    --pp-card: #ffffff;
    --pp-radius: 14px;
    --pp-shadow: 0 16px 36px rgba(10,34,51,0.08);
    --pp-shadow-hover: 0 22px 44px rgba(10,34,51,0.12);
    --pp-transition: 200ms ease;
  }
  body {
    font-family: var(--pp-font);
    color: var(--pp-ink);
    background-color: #f7fbfc;
    text-rendering: optimizeLegibility;
    -webkit-font-smoothing: antialiased;
  }
  h1, h2, h3, h4, h5, h6, .title {
    font-family: var(--pp-font);
    letter-spacing: -0.01em;
    color: var(--pp-ink);
  }
  /* Global reveal animation */
  .pp-reveal { opacity: 0; transform: translateY(18px); transition: opacity 320ms ease, transform 320ms ease; }
  .pp-reveal.pp-visible { opacity: 1; transform: translateY(0); }
  @media (prefers-reduced-motion: reduce) {
    * { transition-duration: 0ms !important; animation-duration: 0ms !important; }
    .pp-reveal { opacity: 1 !important; transform: none !important; }
  }
  .product-layout .product-thumb {
    border-radius: var(--pp-radius);
    background: var(--pp-card);
    box-shadow: var(--pp-shadow);
    transition: transform var(--pp-transition), box-shadow var(--pp-transition), border-color var(--pp-transition);
    border: 1px solid #e8eff3;
    overflow: hidden;
  }
  .product-layout .product-thumb:hover {
    transform: translateY(-6px);
    box-shadow: var(--pp-shadow-hover);
    border-color: rgba(12,122,119,0.24);
  }
  .product-layout .product-thumb .image {
    padding: 12px 12px 6px;
    background: linear-gradient(145deg, #f6fbfb 0%, #ffffff 60%);
  }
  .product-layout .product-thumb .image img {
    border-radius: 12px;
    transition: transform var(--pp-transition);
  }
  .product-layout .product-thumb:hover .image img.img-first { transform: scale(1.04); }
  .product-layout .product-thumb .name a {
    font-weight: 700;
    color: var(--pp-ink);
    line-height: 1.3;
  }
  .product-layout .product-thumb .name a:hover { color: var(--pp-primary); }
  .product-layout .product-thumb .price .price-new,
  .product-layout .product-thumb .price .price-normal {
    color: var(--pp-primary);
    font-weight: 700;
  }
  .product-layout .product-thumb .price .price-old {
    color: var(--pp-subtle);
    font-weight: 500;
  }
  .product-layout .product-thumb .buttons-wrapper .btn,
  .product-layout .product-thumb .button-group .btn {
    border-radius: 999px;
    font-weight: 700;
    transition: transform var(--pp-transition), box-shadow var(--pp-transition), background var(--pp-transition);
  }
  .product-layout .product-thumb .btn-cart {
    background: var(--pp-primary);
    border-color: var(--pp-primary);
    color: #fff;
    box-shadow: 0 10px 24px rgba(12,122,119,0.26);
  }
  .product-layout .product-thumb .btn-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(12,122,119,0.32);
  }
  .product-layout .product-thumb .btn-wishlist,
  .product-layout .product-thumb .btn-compare {
    background: var(--pp-primary-soft);
    color: var(--pp-primary);
    border-color: transparent;
  }
  .product-layout .product-thumb .btn-wishlist:hover,
  .product-layout .product-thumb .btn-compare:hover {
    background: #d9efed;
    transform: translateY(-2px);
  }
  .product-layout .product-thumb .description {
    color: var(--pp-subtle);
    min-height: 38px;
  }
  .product-layout .product-thumb .rating .fa-stack {
    color: #f7b500;
  }
  .quickview-button .btn-quickview {
    border-radius: 12px;
    background: rgba(10,34,51,0.06);
  }
  .quickview-button .btn-quickview:hover {
    background: rgba(12,122,119,0.14);
    color: var(--pp-primary);
  }
</style>
</head>
<body class=\"";
        // line 245
        echo ($context["class"] ?? null);
        echo "\">

";
        // line 247
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 247), "get", ["journal3_home_h1"], "method", false, false, false, 247)) {
            // line 248
            echo "  <h1 class=\"sr-only\" style=\"position: absolute; height: 1px; width: 1px; clip: rect(0,0,0,0);\">";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 248), "get", ["journal3_home_h1"], "method", false, false, false, 248);
            echo "</h1>
";
        }
        // line 250
        echo "
";
        // line 251
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 251), "get", ["oldBrowserStatus"], "method", false, false, false, 251)) {
            // line 252
            echo "<div class=\"old-browser\">
  <div class=\"ob-content\">
    <h2 class=\"ob-title\">";
            // line 254
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 254), "get", ["oldBrowserTitle"], "method", false, false, false, 254);
            echo "</h2>
    <span class=\"ob-text\">";
            // line 255
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 255), "get", ["oldBrowserText"], "method", false, false, false, 255);
            echo "</span>
    <div class=\"ob-links\">
      <a href=\"https://www.google.com/chrome/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 258
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 258), "get", ["oldBrowserChrome"], "method", false, false, false, 258);
            echo "\" alt=\"Chrome\" />
        <span class=\"ob-name\">Chrome</span>
      </a>
      <a href=\"https://www.mozilla.org/firefox/new/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 262
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 262), "get", ["oldBrowserFirefox"], "method", false, false, false, 262);
            echo "\" alt=\"Firefox\" />
        <span class=\"ob-name\">Firefox</span>
      </a>
      <a href=\"https://www.microsoft.com/en-us/windows/microsoft-edge\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 266
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 266), "get", ["oldBrowserEdge"], "method", false, false, false, 266);
            echo "\" alt=\"edge\" />
        <span class=\"ob-name\">Microsoft Edge</span>
      </a>
      <a href=\"https://www.opera.com/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 270
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 270), "get", ["oldBrowserOpera"], "method", false, false, false, 270);
            echo "\" alt=\"opera\" />
        <span class=\"ob-name\">Opera</span>
      </a>
      <a href=\"https://www.apple.com/lae/safari/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 274
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 274), "get", ["oldBrowserSafari"], "method", false, false, false, 274);
            echo "\" alt=\"safari\" />
        <span class=\"ob-name\">Safari on Mac</span>
      </a>
    </div>
  </div>
</div>
";
        }
        // line 281
        echo "
";
        // line 282
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 282), "isPopup", [], "method", false, false, false, 282)) {
            // line 283
            echo "<div class=\"mobile-container mobile-main-menu-container\">
  <div class=\"mobile-wrapper-header\">
    <span>";
            // line 285
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 285), "get", ["headerMobileMenuTitle"], "method", false, false, false, 285);
            echo "</span>
    ";
            // line 286
            if ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 286), "get", ["mobileLangPosition"], "method", false, false, false, 286) == "menu")) {
                // line 287
                echo "      <div class=\"language-currency top-menu\">
        <div class=\"mobile-currency-wrapper\">
            ";
                // line 289
                echo ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 289), "hasClass", ["mobile-header-active"], "method", false, false, false, 289)) ? (($context["currency"] ?? null)) : (""));
                echo "
        </div>
        <div class=\"mobile-language-wrapper\">
            ";
                // line 292
                echo ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 292), "hasClass", ["mobile-header-active"], "method", false, false, false, 292)) ? (($context["language"] ?? null)) : (""));
                echo "
        </div>
      </div>
    ";
            }
            // line 296
            echo "    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-main-menu-wrapper\">
    ";
            // line 299
            echo (((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 299), "isPhone", [], "method", false, false, false, 299) || (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 299), "isTablet", [], "method", false, false, false, 299) && (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 299), "get", ["mobileHeaderOn"], "method", false, false, false, 299) == "tablet")))) ? (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 299), "get", ["mobile_main_menu"], "method", false, false, false, 299)) : (""));
            echo "
  </div>
</div>

<div class=\"mobile-container mobile-filter-container\">
  <div class=\"mobile-wrapper-header\"></div>
  <div class=\"mobile-filter-wrapper\"></div>
</div>

<div class=\"mobile-container mobile-cart-content-container\">
  <div class=\"mobile-wrapper-header\">
    <span>";
            // line 310
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 310), "get", ["headerMobileCartTitle"], "method", false, false, false, 310);
            echo "</span>
    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-cart-content-wrapper cart-content\"></div>
</div>
";
        }
        // line 316
        echo "
";
        // line 317
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "popup"]], "method", false, false, false, 317);
        echo "

<div class=\"site-wrapper\">

  ";
        // line 321
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "header_notice"]], "method", false, false, false, 321);
        echo "

  ";
        // line 323
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 323), "isPopup", [], "method", false, false, false, 323)) {
            // line 324
            echo "  <header class=\"header-";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 324), "get", ["headerType"], "method", false, false, false, 324);
            echo "\">
    ";
            // line 325
            if (( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 325), "hasClass", ["mobile-header-active"], "method", false, false, false, 325) && twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 325), "get", ["headerType"], "method", false, false, false, 325))) {
                // line 326
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/desktop/" . twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 326), "get", ["headerType"], "method", false, false, false, 326)) . ".twig"), "journal3/template/common/header.twig", 326)->display($context);
                // line 327
                echo "    ";
            }
            // line 328
            echo "    ";
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 328), "get", ["mobileHeaderType"], "method", false, false, false, 328)) {
                // line 329
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/mobile/header_mobile_" . twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 329), "get", ["mobileHeaderType"], "method", false, false, false, 329)) . ".twig"), "journal3/template/common/header.twig", 329)->display($context);
                // line 330
                echo "    ";
            }
            // line 331
            echo "  </header>
  ";
        }
        // line 333
        echo "
  ";
        // line 334
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "fullscreen_slider"]], "method", false, false, false, 334);
        echo "
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "journal3/template/common/header.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  654 => 334,  651 => 333,  647 => 331,  644 => 330,  641 => 329,  638 => 328,  635 => 327,  632 => 326,  630 => 325,  625 => 324,  623 => 323,  618 => 321,  611 => 317,  608 => 316,  599 => 310,  585 => 299,  580 => 296,  573 => 292,  567 => 289,  563 => 287,  561 => 286,  557 => 285,  553 => 283,  551 => 282,  548 => 281,  538 => 274,  531 => 270,  524 => 266,  517 => 262,  510 => 258,  504 => 255,  500 => 254,  496 => 252,  494 => 251,  491 => 250,  485 => 248,  483 => 247,  478 => 245,  360 => 129,  355 => 126,  353 => 125,  340 => 123,  336 => 122,  330 => 120,  328 => 119,  323 => 117,  320 => 116,  312 => 114,  308 => 113,  297 => 111,  293 => 110,  281 => 107,  275 => 105,  273 => 104,  269 => 103,  262 => 100,  255 => 97,  253 => 96,  251 => 95,  245 => 93,  243 => 92,  238 => 91,  228 => 89,  226 => 88,  212 => 85,  208 => 84,  206 => 83,  200 => 81,  198 => 80,  192 => 78,  190 => 77,  185 => 74,  183 => 73,  156 => 49,  152 => 48,  144 => 42,  138 => 39,  136 => 38,  129 => 36,  126 => 35,  123 => 34,  119 => 33,  117 => 32,  113 => 31,  109 => 30,  105 => 29,  99 => 26,  95 => 25,  91 => 24,  86 => 23,  84 => 22,  80 => 20,  76 => 19,  72 => 18,  53 => 12,  50 => 11,  39 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/header.twig", "");
    }
}
