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
class __TwigTemplate_6af513f5efa4c31e5d4d805fc0951dbe extends Template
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
<title>";
        // line 17
        echo ($context["title"] ?? null);
        echo "</title>
<base href=\"";
        // line 18
        echo ($context["base"] ?? null);
        echo "\" />
<link rel=\"preload\" href=\"";
        // line 19
        echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 19), "get", ["icons_preload_url"], "method", false, false, false, 19);
        echo "\" as=\"font\" crossorigin>
";
        // line 21
        $context["social_image"] = (($context["base"] ?? null) . "image/catalog/logo.png");
        // line 22
        echo "<meta property=\"og:title\" content=\"";
        echo ($context["title"] ?? null);
        echo "\"/>
<meta property=\"og:description\" content=\"";
        // line 23
        echo ((($context["description"] ?? null)) ?: (""));
        echo "\"/>
<meta property=\"og:url\" content=\"";
        // line 24
        echo ($context["base"] ?? null);
        echo "\"/>
<meta property=\"og:image\" content=\"";
        // line 25
        echo ($context["social_image"] ?? null);
        echo "\"/>
<meta property=\"og:type\" content=\"website\"/>
<meta name=\"twitter:card\" content=\"summary_large_image\"/>
<meta name=\"twitter:title\" content=\"";
        // line 28
        echo ($context["title"] ?? null);
        echo "\"/>
<meta name=\"twitter:description\" content=\"";
        // line 29
        echo ((($context["description"] ?? null)) ?: (""));
        echo "\"/>
<meta name=\"twitter:image\" content=\"";
        // line 30
        echo ($context["social_image"] ?? null);
        echo "\"/>
";
        // line 31
        $context["has_canonical"] = false;
        // line 32
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["links"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
            // line 33
            echo "  ";
            if ((twig_get_attribute($this->env, $this->source, $context["link"], "rel", [], "any", false, false, false, 33) == "canonical")) {
                // line 34
                echo "    ";
                $context["has_canonical"] = true;
                // line 35
                echo "  ";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['link'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 37
        if ( !($context["has_canonical"] ?? null)) {
            // line 38
            echo "<link rel=\"canonical\" href=\"";
            echo ($context["base"] ?? null);
            echo "\"/>
";
        }
        // line 41
        echo "<script type=\"application/ld+json\">
{
  \"@context\": \"https://schema.org\",
  \"@type\": [\"WebSite\", \"Pharmacy\", \"LocalBusiness\"],
  \"name\": \"Portal Pharmacy Kenya\",
  \"url\": \"https://portalpharmacy.ke/\",
  \"logo\": \"";
        // line 47
        echo ($context["social_image"] ?? null);
        echo "\",
  \"image\": \"";
        // line 48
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
        // line 72
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 72), "hasFonts", [], "method", false, false, false, 72)) {
            // line 73
            echo "<link rel=\"preconnect\" href=\"https://fonts.googleapis.com/\" crossorigin>
<link rel=\"preconnect\" href=\"https://fonts.gstatic.com/\" crossorigin>
";
        }
        // line 76
        if (($context["description"] ?? null)) {
            // line 77
            echo "<meta name=\"description\" content=\"";
            echo ($context["description"] ?? null);
            echo "\" />
";
        }
        // line 79
        if (($context["keywords"] ?? null)) {
            // line 80
            echo "<meta name=\"keywords\" content=\"";
            echo ($context["keywords"] ?? null);
            echo "\" />
";
        }
        // line 82
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 82), "isPopup", [], "method", false, false, false, 82)) {
            // line 83
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/seo/meta_tags"], "method", false, false, false, 83));
            foreach ($context['_seq'] as $context["key"] => $context["tag"]) {
                // line 84
                echo "<meta ";
                echo twig_get_attribute($this->env, $this->source, $context["tag"], "type", [], "any", false, false, false, 84);
                echo "=\"";
                echo $context["key"];
                echo "\" content=\"";
                echo twig_get_attribute($this->env, $this->source, $context["tag"], "content", [], "any", false, false, false, 84);
                echo "\"/>
";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['key'], $context['tag'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        // line 87
        if (twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "constant", ["JOURNAL3_SENTRY_DSN_LOADER"], "method", false, false, false, 87)) {
            // line 88
            echo "<script src=\"";
            echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "constant", ["JOURNAL3_SENTRY_DSN_LOADER"], "method", false, false, false, 88);
            echo "\" crossorigin=\"anonymous\" ";
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 88), "get", ["performanceJSDefer"], "method", false, false, false, 88)) {
                echo " defer ";
            }
            echo "></script>
";
        }
        // line 90
        echo "<script>window['Journal'] = ";
        echo json_encode(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 90), "getJs", [], "method", false, false, false, 90));
        echo ";</script>
";
        // line 91
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 91), "isPopup", [], "method", false, false, false, 91)) {
            // line 92
            echo "<script>";
            echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/mql"], "method", false, false, false, 92);
            echo "</script>
";
        }
        // line 94
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 94), "hasFonts", [], "method", false, false, false, 94)) {
            // line 95
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 95), "get", ["performanceAsyncFontsStatus"], "method", false, false, false, 95)) {
                // line 96
                echo "<script>WebFontConfig = { google: { families: ";
                echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 96), "getFonts", [true], "method", false, false, false, 96);
                echo " } };</script>
<script src=\"https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js\" async></script>
";
            } else {
                // line 99
                echo "<link href=\"https://fonts.googleapis.com/css?family=";
                echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 99), "getFonts", [false], "method", false, false, false, 99);
                echo "\" type=\"text/css\" rel=\"stylesheet\"/>
";
            }
        }
        // line 102
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 102), "getStyles", [($context["styles"] ?? null)], "method", false, false, false, 102));
        foreach ($context['_seq'] as $context["_key"] => $context["style"]) {
            // line 103
            if (twig_get_attribute($this->env, $this->source, $context["style"], "content", [], "any", false, false, false, 103)) {
                // line 104
                echo "<style>";
                echo twig_get_attribute($this->env, $this->source, $context["style"], "content", [], "any", false, false, false, 104);
                echo "</style>
";
            } else {
                // line 106
                echo "<link href=\"";
                echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 106), "staticUrl", [twig_get_attribute($this->env, $this->source, $context["style"], "href", [], "any", false, false, false, 106), false], "method", false, false, false, 106);
                echo "\" type=\"text/css\" rel=\"";
                echo twig_get_attribute($this->env, $this->source, $context["style"], "rel", [], "any", false, false, false, 106);
                echo "\" media=\"all\" />
";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['style'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 109
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["links"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
            // line 110
            echo "<link href=\"";
            echo twig_get_attribute($this->env, $this->source, $context["link"], "href", [], "any", false, false, false, 110);
            echo "\" rel=\"";
            echo twig_get_attribute($this->env, $this->source, $context["link"], "rel", [], "any", false, false, false, 110);
            echo "\" />
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['link'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 112
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["analytics"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["analytic"]) {
            // line 113
            echo $context["analytic"];
            echo "
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['analytic'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 115
        echo "<style>
";
        // line 116
        echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 116), "getCss", [], "method", false, false, false, 116);
        echo "
</style>
";
        // line 118
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 118), "get", ["customCSS"], "method", false, false, false, 118)) {
            // line 119
            echo "<style>";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 119), "get", ["customCSS"], "method", false, false, false, 119);
            echo "</style>
";
        }
        // line 121
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 121), "getScripts", ["header", ($context["scripts"] ?? null)], "method", false, false, false, 121));
        foreach ($context['_seq'] as $context["_key"] => $context["script"]) {
            // line 122
            echo "<script src=\"";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 122), "staticUrl", [$context["script"], false], "method", false, false, false, 122);
            echo "\" ";
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 122), "get", ["performanceJSDefer"], "method", false, false, false, 122)) {
                echo " defer ";
            }
            echo "></script>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['script'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 124
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 124), "get", ["customCodeHeader"], "method", false, false, false, 124)) {
            // line 125
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 125), "get", ["customCodeHeader"], "method", false, false, false, 125);
            echo "
";
        }
        // line 128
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
  }
  h1, h2, h3, h4, h5, h6, .title {
    font-family: var(--pp-font);
    letter-spacing: -0.01em;
    color: var(--pp-ink);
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
        // line 235
        echo ($context["class"] ?? null);
        echo "\">

";
        // line 237
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 237), "get", ["journal3_home_h1"], "method", false, false, false, 237)) {
            // line 238
            echo "  <h1 class=\"sr-only\" style=\"position: absolute; height: 1px; width: 1px; clip: rect(0,0,0,0);\">";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 238), "get", ["journal3_home_h1"], "method", false, false, false, 238);
            echo "</h1>
";
        }
        // line 240
        echo "
";
        // line 241
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 241), "get", ["oldBrowserStatus"], "method", false, false, false, 241)) {
            // line 242
            echo "<div class=\"old-browser\">
  <div class=\"ob-content\">
    <h2 class=\"ob-title\">";
            // line 244
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 244), "get", ["oldBrowserTitle"], "method", false, false, false, 244);
            echo "</h2>
    <span class=\"ob-text\">";
            // line 245
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 245), "get", ["oldBrowserText"], "method", false, false, false, 245);
            echo "</span>
    <div class=\"ob-links\">
      <a href=\"https://www.google.com/chrome/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 248
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 248), "get", ["oldBrowserChrome"], "method", false, false, false, 248);
            echo "\" alt=\"Chrome\" />
        <span class=\"ob-name\">Chrome</span>
      </a>
      <a href=\"https://www.mozilla.org/firefox/new/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 252
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 252), "get", ["oldBrowserFirefox"], "method", false, false, false, 252);
            echo "\" alt=\"Firefox\" />
        <span class=\"ob-name\">Firefox</span>
      </a>
      <a href=\"https://www.microsoft.com/en-us/windows/microsoft-edge\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 256
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 256), "get", ["oldBrowserEdge"], "method", false, false, false, 256);
            echo "\" alt=\"edge\" />
        <span class=\"ob-name\">Microsoft Edge</span>
      </a>
      <a href=\"https://www.opera.com/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 260
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 260), "get", ["oldBrowserOpera"], "method", false, false, false, 260);
            echo "\" alt=\"opera\" />
        <span class=\"ob-name\">Opera</span>
      </a>
      <a href=\"https://www.apple.com/lae/safari/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 264
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 264), "get", ["oldBrowserSafari"], "method", false, false, false, 264);
            echo "\" alt=\"safari\" />
        <span class=\"ob-name\">Safari on Mac</span>
      </a>
    </div>
  </div>
</div>
";
        }
        // line 271
        echo "
";
        // line 272
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 272), "isPopup", [], "method", false, false, false, 272)) {
            // line 273
            echo "<div class=\"mobile-container mobile-main-menu-container\">
  <div class=\"mobile-wrapper-header\">
    <span>";
            // line 275
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 275), "get", ["headerMobileMenuTitle"], "method", false, false, false, 275);
            echo "</span>
    ";
            // line 276
            if ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 276), "get", ["mobileLangPosition"], "method", false, false, false, 276) == "menu")) {
                // line 277
                echo "      <div class=\"language-currency top-menu\">
        <div class=\"mobile-currency-wrapper\">
            ";
                // line 279
                echo ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 279), "hasClass", ["mobile-header-active"], "method", false, false, false, 279)) ? (($context["currency"] ?? null)) : (""));
                echo "
        </div>
        <div class=\"mobile-language-wrapper\">
            ";
                // line 282
                echo ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 282), "hasClass", ["mobile-header-active"], "method", false, false, false, 282)) ? (($context["language"] ?? null)) : (""));
                echo "
        </div>
      </div>
    ";
            }
            // line 286
            echo "    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-main-menu-wrapper\">
    ";
            // line 289
            echo (((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 289), "isPhone", [], "method", false, false, false, 289) || (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 289), "isTablet", [], "method", false, false, false, 289) && (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 289), "get", ["mobileHeaderOn"], "method", false, false, false, 289) == "tablet")))) ? (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 289), "get", ["mobile_main_menu"], "method", false, false, false, 289)) : (""));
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
            // line 300
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 300), "get", ["headerMobileCartTitle"], "method", false, false, false, 300);
            echo "</span>
    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-cart-content-wrapper cart-content\"></div>
</div>
";
        }
        // line 306
        echo "
";
        // line 307
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "popup"]], "method", false, false, false, 307);
        echo "

<div class=\"site-wrapper\">

  ";
        // line 311
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "header_notice"]], "method", false, false, false, 311);
        echo "

  ";
        // line 313
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 313), "isPopup", [], "method", false, false, false, 313)) {
            // line 314
            echo "  <header class=\"header-";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 314), "get", ["headerType"], "method", false, false, false, 314);
            echo "\">
    ";
            // line 315
            if (( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 315), "hasClass", ["mobile-header-active"], "method", false, false, false, 315) && twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 315), "get", ["headerType"], "method", false, false, false, 315))) {
                // line 316
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/desktop/" . twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 316), "get", ["headerType"], "method", false, false, false, 316)) . ".twig"), "journal3/template/common/header.twig", 316)->display($context);
                // line 317
                echo "    ";
            }
            // line 318
            echo "    ";
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 318), "get", ["mobileHeaderType"], "method", false, false, false, 318)) {
                // line 319
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/mobile/header_mobile_" . twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 319), "get", ["mobileHeaderType"], "method", false, false, false, 319)) . ".twig"), "journal3/template/common/header.twig", 319)->display($context);
                // line 320
                echo "    ";
            }
            // line 321
            echo "  </header>
  ";
        }
        // line 323
        echo "
  ";
        // line 324
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "fullscreen_slider"]], "method", false, false, false, 324);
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
        return array (  644 => 324,  641 => 323,  637 => 321,  634 => 320,  631 => 319,  628 => 318,  625 => 317,  622 => 316,  620 => 315,  615 => 314,  613 => 313,  608 => 311,  601 => 307,  598 => 306,  589 => 300,  575 => 289,  570 => 286,  563 => 282,  557 => 279,  553 => 277,  551 => 276,  547 => 275,  543 => 273,  541 => 272,  538 => 271,  528 => 264,  521 => 260,  514 => 256,  507 => 252,  500 => 248,  494 => 245,  490 => 244,  486 => 242,  484 => 241,  481 => 240,  475 => 238,  473 => 237,  468 => 235,  359 => 128,  354 => 125,  352 => 124,  339 => 122,  335 => 121,  329 => 119,  327 => 118,  322 => 116,  319 => 115,  311 => 113,  307 => 112,  296 => 110,  292 => 109,  280 => 106,  274 => 104,  272 => 103,  268 => 102,  261 => 99,  254 => 96,  252 => 95,  250 => 94,  244 => 92,  242 => 91,  237 => 90,  227 => 88,  225 => 87,  211 => 84,  207 => 83,  205 => 82,  199 => 80,  197 => 79,  191 => 77,  189 => 76,  184 => 73,  182 => 72,  155 => 48,  151 => 47,  143 => 41,  137 => 38,  135 => 37,  128 => 35,  125 => 34,  122 => 33,  118 => 32,  116 => 31,  112 => 30,  108 => 29,  104 => 28,  98 => 25,  94 => 24,  90 => 23,  85 => 22,  83 => 21,  79 => 19,  75 => 18,  71 => 17,  53 => 12,  50 => 11,  39 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/header.twig", "");
    }
}
