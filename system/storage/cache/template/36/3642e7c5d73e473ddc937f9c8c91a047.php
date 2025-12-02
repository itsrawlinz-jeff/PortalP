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

/* journal3/template/common/home.twig */
class __TwigTemplate_be2df231e65243b87bd98fcdf1aa867e extends Template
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
        echo ($context["header"] ?? null);
        echo "
";
        // line 2
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/layout", "top"], "method", false, false, false, 2);
        echo "

<!-- PortalPharmacy: Journal3 homepage enhanced layout (keeps j3 controllers and content modules intact) -->
<link href=\"catalog/view/theme/journal3/stylesheet/portalpharmacy.home.css\" rel=\"stylesheet\">
<script defer src=\"catalog/view/javascript/portalpharmacy.home.js\"></script>

<main id=\"pp-home-j3\">
  <section class=\"pp-hero\" data-reveal>
    <div class=\"pp-hero__content\">
      <div class=\"pp-eyebrow\">Portal Pharmacy Kenya</div>
      <h1 class=\"pp-hero__title\">Trusted pharmacy & beauty — fast delivery across Kenya</h1>
      <p class=\"pp-hero__lead\">Authentic brands, licensed pharmacists, secure payments. Free Nairobi delivery above KES 3,500.</p>
      <div class=\"pp-cta\">
        <a class=\"pp-btn pp-btn--primary\" href=\"index.php?route=product/search&search=skincare\">Shop Skincare</a>
        <a class=\"pp-btn pp-btn--ghost\" href=\"index.php?route=product/search&search=supplements\">Shop Supplements</a>
      </div>
    </div>
    <div class=\"pp-hero__visual\" aria-hidden=\"true\">
      <img src=\"image/catalog/hero-visual.png\" alt=\"Portal Pharmacy hero\" loading=\"lazy\">
    </div>
  </section>

  ";
        // line 24
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/seo/rich_snippets"], "method", false, false, false, 24);
        echo "

  <!-- Preserve modules injected by Journal3 (e.g., featured, banners) by printing content_top and content_bottom in modern slots -->
  <section class=\"pp-section\" aria-label=\"Featured modules\" data-reveal>
    <div class=\"pp-section__header\"><h2 class=\"pp-section__title\">Featured</h2></div>
    <div class=\"pp-products\">";
        // line 29
        echo ($context["content_top"] ?? null);
        echo "</div>
  </section>

  <section class=\"pp-usp\" aria-label=\"Why choose us\" data-reveal>
    <div class=\"pp-usp__item\"><div class=\"pp-usp__icon\">🚚</div><div><div class=\"pp-usp__label\">Free delivery</div><div class=\"pp-usp__sub\">On orders above KES 3,500</div></div></div>
    <div class=\"pp-usp__item\"><div class=\"pp-usp__icon\">✅</div><div><div class=\"pp-usp__label\">100% Genuine</div><div class=\"pp-usp__sub\">Authentic brands</div></div></div>
    <div class=\"pp-usp__item\"><div class=\"pp-usp__icon\">💊</div><div><div class=\"pp-usp__label\">Licensed Pharmacists</div><div class=\"pp-usp__sub\">Professional advice</div></div></div>
    <div class=\"pp-usp__item\"><div class=\"pp-usp__icon\">🔒</div><div><div class=\"pp-usp__label\">Secure Payments</div><div class=\"pp-usp__sub\">M-Pesa, Card & Pay on Delivery</div></div></div>
  </section>

  <section class=\"pp-section\" aria-label=\"Collections\" data-reveal>
    <div class=\"pp-section__header\"><h2 class=\"pp-section__title\">Shop Collections</h2></div>
    <div class=\"pp-cats\">";
        // line 41
        echo ($context["content_bottom"] ?? null);
        echo "</div>
  </section>

  <section class=\"pp-section\" aria-label=\"Articles\" data-reveal>
    <div class=\"pp-section__header\"><h2 class=\"pp-section__title\">From our blog</h2></div>
    <div class=\"pp-blog\">";
        // line 46
        echo "</div>
  </section>

  ";
        // line 49
        echo ($context["column_left"] ?? null);
        echo "
  <div id=\"common-home\" class=\"container home-main\" style=\"padding-top:18px\">
    <div class=\"row\">
      ";
        // line 52
        if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
            // line 53
            echo "      ";
            $context["class"] = "col-sm-6";
            // line 54
            echo "      ";
        } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
            // line 55
            echo "      ";
            $context["class"] = "col-sm-9";
            // line 56
            echo "      ";
        } else {
            // line 57
            echo "      ";
            $context["class"] = "col-sm-12";
            // line 58
            echo "      ";
        }
        // line 59
        echo "      <div id=\"content\" class=\"";
        echo ($context["class"] ?? null);
        echo "\">";
        echo ($context["content_top"] ?? null);
        echo ($context["content_bottom"] ?? null);
        echo "</div>
      ";
        // line 60
        echo ($context["column_right"] ?? null);
        echo "
    </div>
  </div>

  <!-- Small inline style override for Journal3 to use the new home CSS if not already included -->
  <style>
    @import url('catalog/view/theme/journal3/stylesheet/portalpharmacy.home.css');
  </style>
</main>

";
        // line 70
        echo ($context["footer"] ?? null);
        echo "
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "journal3/template/common/home.twig";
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
        return array (  149 => 70,  136 => 60,  128 => 59,  125 => 58,  122 => 57,  119 => 56,  116 => 55,  113 => 54,  110 => 53,  108 => 52,  102 => 49,  97 => 46,  89 => 41,  74 => 29,  66 => 24,  41 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/home.twig", "");
    }
}
