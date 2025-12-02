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
class __TwigTemplate_fed0e4381d41e308f917030067b1a1c0 extends Template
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
  html { scroll-behavior: smooth; }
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
  a:focus-visible, button:focus-visible {
    outline: 2px solid var(--pp-primary);
    outline-offset: 2px;
    box-shadow: 0 0 0 2px rgba(12,122,119,0.25);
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
  .product-layout .product-thumb .img-ratio {
    position: relative;
    padding-top: 120%;
    overflow: hidden;
    border-radius: 12px;
  }
  .product-layout .product-thumb .img-ratio img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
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
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .product-layout .product-thumb .rating .fa-stack {
    color: #f7b500;
  }
  .product-brand {
    display: inline-flex;
    align-items: center;
    background: var(--pp-primary-soft);
    color: var(--pp-primary);
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 700;
    margin-bottom: 6px;
    font-size: 12px;
  }
  .pp-card { position: relative; overflow: hidden; }
  .pp-chip { background: var(--pp-primary-soft); color: var(--pp-primary); border-radius: 999px; padding: 6px 12px; font-weight: 700; }
  .pp-solid-btn { background: var(--pp-primary); color: #fff; border-color: var(--pp-primary); box-shadow: 0 12px 28px rgba(12,122,119,0.25); }
  .pp-solid-btn:hover { transform: translateY(-2px); box-shadow: 0 16px 32px rgba(12,122,119,0.3); }
  .pp-ghost-btn { background: #eef6f6; color: var(--pp-primary); border-color: transparent; }
  .pp-ghost-btn:hover { background: #dff0ef; transform: translateY(-2px); }
  .pp-card-buttons { margin-top: 10px; }
  .product-layout .product-thumb .stepper {
    border-radius: 12px;
    border-color: #dbe6eb;
    max-width: 70px;
    opacity: 0;
    transform: translateY(4px);
    transition: opacity 160ms ease, transform 160ms ease;
  }
  .product-layout .product-thumb .stepper input { max-width: 60px; text-align: center; }
  .product-layout .product-thumb .stepper span { right: 6px; }
  .product-layout .product-thumb:hover .stepper {
    opacity: 1;
    transform: translateY(0);
  }
  .product-layout .product-thumb .price { display: flex; justify-content: space-between; align-items: baseline; }
  .product-layout .product-thumb .price div { display: flex; gap: 8px; align-items: baseline; }
  .product-layout .product-thumb .price .price-new { font-size: 18px; }
  .product-layout .product-thumb .price .price-old { font-size: 13px; }
  .product-offer-badge {
    position: absolute;
    top: 10px; left: 10px;
    background: #ea5455;
    color: #fff;
    padding: 6px 10px;
    border-radius: 12px;
    font-weight: 700;
    box-shadow: 0 10px 24px rgba(234,84,85,0.24);
  }
  .product-layout .product-thumb .name {
    min-height: 44px;
  }
  .product-layout .product-thumb .name a {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .quickview-button .btn-quickview {
    border-radius: 12px;
    background: rgba(10,34,51,0.06);
  }
  .quickview-button .btn-quickview:hover {
    background: rgba(12,122,119,0.14);
    color: var(--pp-primary);
  }
  /* Breadcrumb + filters */
  .breadcrumb {
    background: #fff;
    border-radius: var(--pp-radius);
    padding: 8px 12px;
    box-shadow: 0 8px 20px rgba(10,34,51,0.06);
  }
  .breadcrumb > li + li:before { color: var(--pp-subtle); }
  .products-filter {
    position: sticky;
    top: 64px;
    z-index: 8;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(6px);
    border: 1px solid #e5edef;
    border-radius: var(--pp-radius);
    box-shadow: 0 12px 28px rgba(10,34,51,0.08);
    padding: 12px;
  }
  .products-filter select.form-control {
    border-radius: 10px;
    border-color: #dbe7ec;
    box-shadow: inset 0 1px 2px rgba(10,34,51,0.05);
  }
  /* Pagination */
  .pagination > li > a, .pagination > li > span {
    border-radius: 10px;
    margin: 0 2px;
    border-color: #dce6eb;
  }
  .pagination > .active > a { background: var(--pp-primary); border-color: var(--pp-primary); }
  /* Refine blocks */
  .refine-item {
    background: #fff;
    border-radius: var(--pp-radius);
    border: 1px solid #e5edef;
    box-shadow: 0 8px 20px rgba(10,34,51,0.05);
    transition: transform var(--pp-transition), box-shadow var(--pp-transition);
  }
  .refine-item:hover { transform: translateY(-3px); box-shadow: var(--pp-shadow); }
  .refine-item img { border-radius: 12px; }
  /* Header elevation on scroll */
  .pp-header-elevated {
    box-shadow: 0 14px 28px rgba(10,34,51,0.12);
    background: rgba(255,255,255,0.96);
    backdrop-filter: blur(8px);
  }
  /* Forms */
  input.form-control, select.form-control, textarea.form-control {
    border-radius: 12px;
    border-color: #dbe6eb;
    box-shadow: inset 0 1px 2px rgba(10,34,51,0.05);
  }
  input.form-control:focus, select.form-control:focus, textarea.form-control:focus {
    border-color: var(--pp-primary);
    box-shadow: 0 0 0 3px rgba(12,122,119,0.18);
  }
  /* Product pills and stats */
  .product-label { border-radius: 12px; padding: 6px 10px; font-weight: 700; }
  .product-thumb .stats { display: flex; gap: 6px; flex-wrap: wrap; }
  .product-thumb .stats span { background: var(--pp-primary-soft); color: var(--pp-primary); padding: 6px 10px; border-radius: 999px; font-weight: 600; }
  /* Countdown */
  .product-thumb .countdown { background: #0c7a77; color: #fff; border-radius: 12px; padding: 6px 10px; }
  /* CTA focus/hover */
  .btn { transition: transform 140ms ease, box-shadow 140ms ease, background 140ms ease; }
  .btn:hover { transform: translateY(-1px); }
  /* Swiper arrows */
  .swiper-button-prev, .swiper-button-next {
    width: 36px; height: 36px; border-radius: 50%;
    background: rgba(255,255,255,0.92);
    box-shadow: 0 10px 24px rgba(10,34,51,0.12);
  }
  /* Images rounded */
  #content img { border-radius: 12px; }
  /* Category description */
  .category-description {
    border-radius: var(--pp-radius);
    padding: 14px;
    background: #fff;
    box-shadow: 0 10px 24px rgba(10,34,51,0.07);
  }
  /* Back to top */
  .pp-backtotop {
    position: fixed;
    right: 16px;
    bottom: 16px;
    width: 46px; height: 46px;
    border-radius: 50%;
    border: none;
    background: var(--pp-primary);
    color: #fff;
    box-shadow: 0 18px 32px rgba(12,122,119,0.28);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    transform: translateY(12px);
    transition: opacity 160ms ease, transform 160ms ease;
    z-index: 999;
  }
  .pp-backtotop.pp-visible {
    opacity: 1;
    transform: translateY(0);
  }
  /* PortalPharmacy product-card overrides (scoped) */
  .pp-product { display: flex; flex-direction: column; gap: 10px; }
  .pp-product-media { position: relative; }
  .pp-img-ratio { padding-top: 100%; border-radius: 12px; overflow: hidden; }
  .pp-product-caption { padding: 0 12px 14px; display: flex; flex-direction: column; gap: 10px; }
  .pp-product-caption .name { font-weight: 700; font-size: 15px; line-height: 1.25; }
  .pp-product-caption .description { font-size: 13px; color: var(--pp-subtle); min-height: 36px; }
  .pp-product-caption .price { display:flex; justify-content:space-between; align-items:baseline; gap:8px; }
  .pp-product-actions { display:flex; gap:8px; align-items:center; margin-top:6px; }
  .pp-product-actions .action-qty { flex:0 0 auto; }
  .pp-product-actions .action-cta { flex:1 1 auto; }
  .pp-full-cta { display:block; width:100%; text-align:center; padding:10px 12px; }
  .pp-product .product-brand { margin-bottom:6px; }
  @media (max-width: 600px) {
    .pp-img-ratio { padding-top: 110%; }
    .pp-product-caption .name { font-size: 14px; }
  }
</style>
</head>
<body class=\"";
        // line 445
        echo ($context["class"] ?? null);
        echo "\">
<button class=\"pp-backtotop\" aria-label=\"Back to top\">↑</button>
<script>
// UI micro improvements: reveal + lazy loading on key images
document.addEventListener('DOMContentLoaded', function() {
  var observer = null;
  if ('IntersectionObserver' in window) {
    observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('pp-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.pp-reveal').forEach(function(el){ observer.observe(el); });
  } else {
    document.querySelectorAll('.pp-reveal').forEach(function(el){ el.classList.add('pp-visible'); });
  }
  document.querySelectorAll('.product-thumb img').forEach(function(img){
    if (!img.hasAttribute('loading')) img.setAttribute('loading','lazy');
    img.setAttribute('decoding','async');
  });
  var back = document.querySelector('.pp-backtotop');
  if (back) {
    var toggleBack = function() {
      if (window.scrollY > 400) back.classList.add('pp-visible'); else back.classList.remove('pp-visible');
    };
    window.addEventListener('scroll', toggleBack, { passive: true });
    toggleBack();
    back.addEventListener('click', function(){ window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }
  // Elevate header on scroll
  var hdr = document.querySelector('.site-wrapper > header');
  if (hdr) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 10) { hdr.classList.add('pp-header-elevated'); }
      else { hdr.classList.remove('pp-header-elevated'); }
    }, { passive: true });
  }
});
</script>

";
        // line 488
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 488), "get", ["journal3_home_h1"], "method", false, false, false, 488)) {
            // line 489
            echo "  <h1 class=\"sr-only\" style=\"position: absolute; height: 1px; width: 1px; clip: rect(0,0,0,0);\">";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 489), "get", ["journal3_home_h1"], "method", false, false, false, 489);
            echo "</h1>
";
        }
        // line 491
        echo "
";
        // line 492
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 492), "get", ["oldBrowserStatus"], "method", false, false, false, 492)) {
            // line 493
            echo "<div class=\"old-browser\">
  <div class=\"ob-content\">
    <h2 class=\"ob-title\">";
            // line 495
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 495), "get", ["oldBrowserTitle"], "method", false, false, false, 495);
            echo "</h2>
    <span class=\"ob-text\">";
            // line 496
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 496), "get", ["oldBrowserText"], "method", false, false, false, 496);
            echo "</span>
    <div class=\"ob-links\">
      <a href=\"https://www.google.com/chrome/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 499
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 499), "get", ["oldBrowserChrome"], "method", false, false, false, 499);
            echo "\" alt=\"Chrome\" />
        <span class=\"ob-name\">Chrome</span>
      </a>
      <a href=\"https://www.mozilla.org/firefox/new/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 503
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 503), "get", ["oldBrowserFirefox"], "method", false, false, false, 503);
            echo "\" alt=\"Firefox\" />
        <span class=\"ob-name\">Firefox</span>
      </a>
      <a href=\"https://www.microsoft.com/en-us/windows/microsoft-edge\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 507
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 507), "get", ["oldBrowserEdge"], "method", false, false, false, 507);
            echo "\" alt=\"edge\" />
        <span class=\"ob-name\">Microsoft Edge</span>
      </a>
      <a href=\"https://www.opera.com/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 511
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 511), "get", ["oldBrowserOpera"], "method", false, false, false, 511);
            echo "\" alt=\"opera\" />
        <span class=\"ob-name\">Opera</span>
      </a>
      <a href=\"https://www.apple.com/lae/safari/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 515
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 515), "get", ["oldBrowserSafari"], "method", false, false, false, 515);
            echo "\" alt=\"safari\" />
        <span class=\"ob-name\">Safari on Mac</span>
      </a>
    </div>
  </div>
</div>
";
        }
        // line 522
        echo "
";
        // line 523
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 523), "isPopup", [], "method", false, false, false, 523)) {
            // line 524
            echo "<div class=\"mobile-container mobile-main-menu-container\">
  <div class=\"mobile-wrapper-header\">
    <span>";
            // line 526
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 526), "get", ["headerMobileMenuTitle"], "method", false, false, false, 526);
            echo "</span>
    ";
            // line 527
            if ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 527), "get", ["mobileLangPosition"], "method", false, false, false, 527) == "menu")) {
                // line 528
                echo "      <div class=\"language-currency top-menu\">
        <div class=\"mobile-currency-wrapper\">
            ";
                // line 530
                echo ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 530), "hasClass", ["mobile-header-active"], "method", false, false, false, 530)) ? (($context["currency"] ?? null)) : (""));
                echo "
        </div>
        <div class=\"mobile-language-wrapper\">
            ";
                // line 533
                echo ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 533), "hasClass", ["mobile-header-active"], "method", false, false, false, 533)) ? (($context["language"] ?? null)) : (""));
                echo "
        </div>
      </div>
    ";
            }
            // line 537
            echo "    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-main-menu-wrapper\">
    ";
            // line 540
            echo (((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 540), "isPhone", [], "method", false, false, false, 540) || (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 540), "isTablet", [], "method", false, false, false, 540) && (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 540), "get", ["mobileHeaderOn"], "method", false, false, false, 540) == "tablet")))) ? (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 540), "get", ["mobile_main_menu"], "method", false, false, false, 540)) : (""));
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
            // line 551
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 551), "get", ["headerMobileCartTitle"], "method", false, false, false, 551);
            echo "</span>
    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-cart-content-wrapper cart-content\"></div>
</div>
";
        }
        // line 557
        echo "
";
        // line 558
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "popup"]], "method", false, false, false, 558);
        echo "

<div class=\"site-wrapper\">

  ";
        // line 562
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "header_notice"]], "method", false, false, false, 562);
        echo "

  ";
        // line 564
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 564), "isPopup", [], "method", false, false, false, 564)) {
            // line 565
            echo "  <header class=\"header-";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 565), "get", ["headerType"], "method", false, false, false, 565);
            echo "\">
    ";
            // line 566
            if (( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 566), "hasClass", ["mobile-header-active"], "method", false, false, false, 566) && twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 566), "get", ["headerType"], "method", false, false, false, 566))) {
                // line 567
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/desktop/" . twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 567), "get", ["headerType"], "method", false, false, false, 567)) . ".twig"), "journal3/template/common/header.twig", 567)->display($context);
                // line 568
                echo "    ";
            }
            // line 569
            echo "    ";
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 569), "get", ["mobileHeaderType"], "method", false, false, false, 569)) {
                // line 570
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/mobile/header_mobile_" . twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 570), "get", ["mobileHeaderType"], "method", false, false, false, 570)) . ".twig"), "journal3/template/common/header.twig", 570)->display($context);
                // line 571
                echo "    ";
            }
            // line 572
            echo "  </header>
  ";
        }
        // line 574
        echo "
  ";
        // line 575
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "fullscreen_slider"]], "method", false, false, false, 575);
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
        return array (  895 => 575,  892 => 574,  888 => 572,  885 => 571,  882 => 570,  879 => 569,  876 => 568,  873 => 567,  871 => 566,  866 => 565,  864 => 564,  859 => 562,  852 => 558,  849 => 557,  840 => 551,  826 => 540,  821 => 537,  814 => 533,  808 => 530,  804 => 528,  802 => 527,  798 => 526,  794 => 524,  792 => 523,  789 => 522,  779 => 515,  772 => 511,  765 => 507,  758 => 503,  751 => 499,  745 => 496,  741 => 495,  737 => 493,  735 => 492,  732 => 491,  726 => 489,  724 => 488,  678 => 445,  360 => 129,  355 => 126,  353 => 125,  340 => 123,  336 => 122,  330 => 120,  328 => 119,  323 => 117,  320 => 116,  312 => 114,  308 => 113,  297 => 111,  293 => 110,  281 => 107,  275 => 105,  273 => 104,  269 => 103,  262 => 100,  255 => 97,  253 => 96,  251 => 95,  245 => 93,  243 => 92,  238 => 91,  228 => 89,  226 => 88,  212 => 85,  208 => 84,  206 => 83,  200 => 81,  198 => 80,  192 => 78,  190 => 77,  185 => 74,  183 => 73,  156 => 49,  152 => 48,  144 => 42,  138 => 39,  136 => 38,  129 => 36,  126 => 35,  123 => 34,  119 => 33,  117 => 32,  113 => 31,  109 => 30,  105 => 29,  99 => 26,  95 => 25,  91 => 24,  86 => 23,  84 => 22,  80 => 20,  76 => 19,  72 => 18,  53 => 12,  50 => 11,  39 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/header.twig", "");
    }
}
