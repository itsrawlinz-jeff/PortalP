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
class __TwigTemplate_ade0b2eb243107f3517a614d0b80d0a9 extends Template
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
        // line 127
        echo "</head>
<body class=\"";
        // line 128
        echo ($context["class"] ?? null);
        echo "\">

";
        // line 130
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 130), "get", ["journal3_home_h1"], "method", false, false, false, 130)) {
            // line 131
            echo "  <h1 class=\"sr-only\" style=\"position: absolute; height: 1px; width: 1px; clip: rect(0,0,0,0);\">";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 131), "get", ["journal3_home_h1"], "method", false, false, false, 131);
            echo "</h1>
";
        }
        // line 133
        echo "
";
        // line 134
        if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 134), "get", ["oldBrowserStatus"], "method", false, false, false, 134)) {
            // line 135
            echo "<div class=\"old-browser\">
  <div class=\"ob-content\">
    <h2 class=\"ob-title\">";
            // line 137
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 137), "get", ["oldBrowserTitle"], "method", false, false, false, 137);
            echo "</h2>
    <span class=\"ob-text\">";
            // line 138
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 138), "get", ["oldBrowserText"], "method", false, false, false, 138);
            echo "</span>
    <div class=\"ob-links\">
      <a href=\"https://www.google.com/chrome/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 141
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 141), "get", ["oldBrowserChrome"], "method", false, false, false, 141);
            echo "\" alt=\"Chrome\" />
        <span class=\"ob-name\">Chrome</span>
      </a>
      <a href=\"https://www.mozilla.org/firefox/new/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 145
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 145), "get", ["oldBrowserFirefox"], "method", false, false, false, 145);
            echo "\" alt=\"Firefox\" />
        <span class=\"ob-name\">Firefox</span>
      </a>
      <a href=\"https://www.microsoft.com/en-us/windows/microsoft-edge\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 149
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 149), "get", ["oldBrowserEdge"], "method", false, false, false, 149);
            echo "\" alt=\"edge\" />
        <span class=\"ob-name\">Microsoft Edge</span>
      </a>
      <a href=\"https://www.opera.com/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 153
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 153), "get", ["oldBrowserOpera"], "method", false, false, false, 153);
            echo "\" alt=\"opera\" />
        <span class=\"ob-name\">Opera</span>
      </a>
      <a href=\"https://www.apple.com/lae/safari/\" target=\"_blank\" rel=\"nofollow\">
        <img src=\"";
            // line 157
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 157), "get", ["oldBrowserSafari"], "method", false, false, false, 157);
            echo "\" alt=\"safari\" />
        <span class=\"ob-name\">Safari on Mac</span>
      </a>
    </div>
  </div>
</div>
";
        }
        // line 164
        echo "
";
        // line 165
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 165), "isPopup", [], "method", false, false, false, 165)) {
            // line 166
            echo "<div class=\"mobile-container mobile-main-menu-container\">
  <div class=\"mobile-wrapper-header\">
    <span>";
            // line 168
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 168), "get", ["headerMobileMenuTitle"], "method", false, false, false, 168);
            echo "</span>
    ";
            // line 169
            if ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 169), "get", ["mobileLangPosition"], "method", false, false, false, 169) == "menu")) {
                // line 170
                echo "      <div class=\"language-currency top-menu\">
        <div class=\"mobile-currency-wrapper\">
            ";
                // line 172
                echo ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 172), "hasClass", ["mobile-header-active"], "method", false, false, false, 172)) ? (($context["currency"] ?? null)) : (""));
                echo "
        </div>
        <div class=\"mobile-language-wrapper\">
            ";
                // line 175
                echo ((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 175), "hasClass", ["mobile-header-active"], "method", false, false, false, 175)) ? (($context["language"] ?? null)) : (""));
                echo "
        </div>
      </div>
    ";
            }
            // line 179
            echo "    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-main-menu-wrapper\">
    ";
            // line 182
            echo (((twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 182), "isPhone", [], "method", false, false, false, 182) || (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 182), "isTablet", [], "method", false, false, false, 182) && (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 182), "get", ["mobileHeaderOn"], "method", false, false, false, 182) == "tablet")))) ? (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 182), "get", ["mobile_main_menu"], "method", false, false, false, 182)) : (""));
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
            // line 193
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 193), "get", ["headerMobileCartTitle"], "method", false, false, false, 193);
            echo "</span>
    <a class=\"x\"></a>
  </div>
  <div class=\"mobile-cart-content-wrapper cart-content\"></div>
</div>
";
        }
        // line 199
        echo "
";
        // line 200
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "popup"]], "method", false, false, false, 200);
        echo "

<div class=\"site-wrapper\">

  ";
        // line 204
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "header_notice"]], "method", false, false, false, 204);
        echo "

  ";
        // line 206
        if ( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 206), "isPopup", [], "method", false, false, false, 206)) {
            // line 207
            echo "  <header class=\"header-";
            echo twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 207), "get", ["headerType"], "method", false, false, false, 207);
            echo "\">
    ";
            // line 208
            if (( !twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "document", [], "any", false, false, false, 208), "hasClass", ["mobile-header-active"], "method", false, false, false, 208) && twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 208), "get", ["headerType"], "method", false, false, false, 208))) {
                // line 209
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/desktop/" . twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 209), "get", ["headerType"], "method", false, false, false, 209)) . ".twig"), "journal3/template/common/header.twig", 209)->display($context);
                // line 210
                echo "    ";
            }
            // line 211
            echo "    ";
            if (twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 211), "get", ["mobileHeaderType"], "method", false, false, false, 211)) {
                // line 212
                echo "      ";
                $this->loadTemplate((("journal3/template/journal3/headers/mobile/header_mobile_" . twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "settings", [], "any", false, false, false, 212), "get", ["mobileHeaderType"], "method", false, false, false, 212)) . ".twig"), "journal3/template/common/header.twig", 212)->display($context);
                // line 213
                echo "    ";
            }
            // line 214
            echo "  </header>
  ";
        }
        // line 216
        echo "
  ";
        // line 217
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", ["position" => "fullscreen_slider"]], "method", false, false, false, 217);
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
        return array (  538 => 217,  535 => 216,  531 => 214,  528 => 213,  525 => 212,  522 => 211,  519 => 210,  516 => 209,  514 => 208,  509 => 207,  507 => 206,  502 => 204,  495 => 200,  492 => 199,  483 => 193,  469 => 182,  464 => 179,  457 => 175,  451 => 172,  447 => 170,  445 => 169,  441 => 168,  437 => 166,  435 => 165,  432 => 164,  422 => 157,  415 => 153,  408 => 149,  401 => 145,  394 => 141,  388 => 138,  384 => 137,  380 => 135,  378 => 134,  375 => 133,  369 => 131,  367 => 130,  362 => 128,  359 => 127,  354 => 125,  352 => 124,  339 => 122,  335 => 121,  329 => 119,  327 => 118,  322 => 116,  319 => 115,  311 => 113,  307 => 112,  296 => 110,  292 => 109,  280 => 106,  274 => 104,  272 => 103,  268 => 102,  261 => 99,  254 => 96,  252 => 95,  250 => 94,  244 => 92,  242 => 91,  237 => 90,  227 => 88,  225 => 87,  211 => 84,  207 => 83,  205 => 82,  199 => 80,  197 => 79,  191 => 77,  189 => 76,  184 => 73,  182 => 72,  155 => 48,  151 => 47,  143 => 41,  137 => 38,  135 => 37,  128 => 35,  125 => 34,  122 => 33,  118 => 32,  116 => 31,  112 => 30,  108 => 29,  104 => 28,  98 => 25,  94 => 24,  90 => 23,  85 => 22,  83 => 21,  79 => 19,  75 => 18,  71 => 17,  53 => 12,  50 => 11,  39 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/header.twig", "");
    }
}
