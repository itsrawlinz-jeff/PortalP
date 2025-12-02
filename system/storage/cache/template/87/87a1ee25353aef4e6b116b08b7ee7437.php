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
class __TwigTemplate_d63672e1f70e33bcc0bc12392dae240d extends Template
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

<div class=\"pp-hero-shell\">
  <div class=\"pp-hero\">
    <div class=\"pp-hero-text\">
      <p class=\"eyebrow\">Portal Pharmacy Kenya</p>
      <h1>Your trusted online pharmacy & beauty store</h1>
      <p class=\"subhead\">Authentic skincare, supplements, baby care, medicine & wellness. Free Nairobi delivery on orders above KES 3,500.</p>
      <div class=\"cta-group\">
        <a class=\"btn-primary\" href=\"index.php?route=product/search&search=skincare\">Shop Skincare</a>
        <a class=\"btn-ghost\" href=\"index.php?route=product/search&search=supplements\">Shop Supplements</a>
        <a class=\"btn-ghost\" href=\"index.php?route=product/search&search=baby\">Shop Baby Care</a>
      </div>
    </div>
    <div class=\"pp-hero-badges\">
      <div class=\"badge-item\">Licensed pharmacy</div>
      <div class=\"badge-item\">Countrywide delivery</div>
      <div class=\"badge-item\">Secure checkout</div>
      <div class=\"badge-item\">Qualified pharmacists</div>
    </div>
  </div>
</div>

<section class=\"pp-usp-strip\">
  <div class=\"pp-usp-inner\">
    <div class=\"usp-item\">
      <span class=\"usp-title\">Free Nairobi delivery</span>
      <span class=\"usp-text\">On orders above KES 3,500</span>
    </div>
    <div class=\"usp-item\">
      <span class=\"usp-title\">Countrywide shipping</span>
      <span class=\"usp-text\">Same-day dispatch on weekdays</span>
    </div>
    <div class=\"usp-item\">
      <span class=\"usp-title\">Licensed pharmacy</span>
      <span class=\"usp-text\">Genuine, cold-chain–handled medicines</span>
    </div>
    <div class=\"usp-item\">
      <span class=\"usp-title\">Talk to a pharmacist</span>
      <span class=\"usp-text\">WhatsApp for quick guidance</span>
    </div>
  </div>
</section>

";
        // line 46
        if ((((($context["content_top"] ?? null) || ($context["content_bottom"] ?? null)) || ($context["column_left"] ?? null)) || ($context["column_right"] ?? null))) {
            // line 47
            echo "<div id=\"common-home\" class=\"container home-main\">
  <div class=\"row\">";
            // line 48
            echo ($context["column_left"] ?? null);
            echo "
    ";
            // line 49
            if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
                // line 50
                echo "    ";
                $context["class"] = "col-sm-6";
                // line 51
                echo "    ";
            } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
                // line 52
                echo "    ";
                $context["class"] = "col-sm-9";
                // line 53
                echo "    ";
            } else {
                // line 54
                echo "    ";
                $context["class"] = "col-sm-12";
                // line 55
                echo "    ";
            }
            // line 56
            echo "    ";
            if ((($context["content_top"] ?? null) || ($context["content_bottom"] ?? null))) {
                // line 57
                echo "    <div id=\"content\" class=\"";
                echo ($context["class"] ?? null);
                echo "\">
      ";
                // line 58
                if (($context["content_top"] ?? null)) {
                    // line 59
                    echo "      <section class=\"home-section home-section--top\">
        ";
                    // line 60
                    echo ($context["content_top"] ?? null);
                    echo "
      </section>
      ";
                }
                // line 63
                echo "
      ";
                // line 64
                if (($context["content_bottom"] ?? null)) {
                    // line 65
                    echo "      <section class=\"home-section home-section--bottom\">
        ";
                    // line 66
                    echo ($context["content_bottom"] ?? null);
                    echo "
      </section>
      ";
                }
                // line 69
                echo "    </div>
    ";
            }
            // line 71
            echo "    ";
            echo ($context["column_right"] ?? null);
            echo "</div>
</div>
";
        }
        // line 74
        echo "
";
        // line 75
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/seo/rich_snippets"], "method", false, false, false, 75);
        echo "
";
        // line 76
        echo ($context["footer"] ?? null);
        echo "

<style>
:root {
  --pp-primary: #0c7a77;
  --pp-accent: #f0f8f8;
  --pp-ink: #0a2233;
  --pp-subtle: #5a6a75;
  --pp-radius: 20px;
  --pp-shadow: 0 18px 40px rgba(12, 122, 119, 0.14);
}
.pp-hero-shell {
  padding: 28px 16px 12px;
  background: linear-gradient(135deg, #0c7a77 0%, #0f9fa6 50%, #17c1c4 100%);
}
.pp-hero {
  max-width: 1140px;
  margin: 0 auto;
  color: #fff;
  display: grid;
  grid-template-columns: 1.2fr 0.8fr;
  gap: 24px;
  align-items: center;
}
.pp-hero-text h1 {
  font-size: 32px;
  line-height: 1.2;
  margin: 8px 0 10px;
}
.pp-hero-text .subhead {
  max-width: 660px;
  color: #e6f7f7;
  font-size: 16px;
}
.pp-hero-text .eyebrow {
  text-transform: uppercase;
  letter-spacing: 0.08em;
  font-weight: 700;
  font-size: 12px;
  margin: 0;
}
.cta-group {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  margin-top: 16px;
}
.btn-primary, .btn-ghost {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 12px 16px;
  border-radius: var(--pp-radius);
  font-weight: 700;
  border: 2px solid transparent;
  transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease, color 180ms ease, border-color 180ms ease;
}
.btn-primary {
  background: #fff;
  color: var(--pp-ink);
  box-shadow: var(--pp-shadow);
}
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 20px 40px rgba(0,0,0,0.16); }
.btn-ghost {
  background: rgba(255,255,255,0.12);
  color: #fff;
  border-color: rgba(255,255,255,0.24);
}
.btn-ghost:hover { transform: translateY(-2px); background: rgba(255,255,255,0.2); }
.pp-hero-badges {
  display: grid;
  grid-template-columns: repeat(2, minmax(0,1fr));
  gap: 10px;
}
.badge-item {
  background: rgba(255,255,255,0.12);
  border: 1px solid rgba(255,255,255,0.24);
  border-radius: 14px;
  padding: 12px;
  font-weight: 700;
  text-align: center;
}
.pp-usp-strip {
  background: #f3faf9;
  border-bottom: 1px solid #e1eeee;
}
.pp-usp-inner {
  max-width: 1140px;
  margin: 0 auto;
  padding: 14px 16px 6px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 8px;
}
.usp-item {
  display: flex;
  flex-direction: column;
  padding: 10px 12px;
  border-radius: 14px;
}
.usp-title {
  font-weight: 700;
  color: var(--pp-ink);
  font-size: 13px;
}
.usp-text {
  font-size: 12px;
  color: var(--pp-subtle);
}
.home-main {
  padding-top: 24px;
  padding-bottom: 32px;
}
.home-section {
  margin-bottom: 32px;
  padding: 18px 16px;
  background: #ffffff;
  border-radius: var(--pp-radius);
  box-shadow: 0 10px 26px rgba(10,34,51,0.06);
}
.pp-quick-tiles {
  max-width: 1140px;
  margin: 22px auto 12px;
  padding: 0 16px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 14px;
}
.tile {
  background: #fff;
  border: 1px solid #e6eef2;
  border-radius: var(--pp-radius);
  padding: 18px;
  box-shadow: 0 8px 24px rgba(10,34,51,0.05);
  transition: transform 180ms ease, box-shadow 180ms ease;
}
.tile:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(10,34,51,0.09); }
.tile h3 { margin-top: 0; margin-bottom: 8px; color: var(--pp-ink); font-size: 18px; }
.tile p { margin: 0 0 12px; color: var(--pp-subtle); font-size: 14px; }
.tile-link { font-weight: 700; color: var(--pp-primary); }
.pp-section {
  max-width: 1140px;
  margin: 24px auto;
  padding: 0 16px;
}
.pp-section-header h2 { margin: 0 0 6px; }
.pp-section-header p { margin: 0 0 14px; color: var(--pp-subtle); }
.pp-need-grid {
  display: grid !important;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 16px;
}
.need-card {
  display: block;
  background: #fff;
  border-radius: var(--pp-radius);
  padding: 14px;
  border: 1px solid #e4ecef;
  box-shadow: 0 8px 20px rgba(10,34,51,0.06);
  transition: transform 160ms ease, box-shadow 160ms ease;
}
.need-card:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(10,34,51,0.1); }
.need-card .need-title { font-weight: 700; color: var(--pp-ink); margin-bottom: 6px; }
.need-card p { margin: 0; color: var(--pp-subtle); font-size: 14px; }
.pp-collection-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 14px;
}
.collection-card {
  display: block;
  background: linear-gradient(135deg, #f0f8f8 0%, #ffffff 55%);
  border-radius: var(--pp-radius);
  padding: 16px;
  border: 1px solid #e2ecef;
  box-shadow: 0 10px 24px rgba(10,34,51,0.07);
  transition: transform 160ms ease, box-shadow 160ms ease;
}
.collection-card:hover { transform: translateY(-3px); box-shadow: 0 18px 32px rgba(10,34,51,0.12); }
.collection-meta { display: grid; gap: 6px; }
.collection-title { font-weight: 800; color: var(--pp-ink); }
.collection-meta p { margin: 0; color: var(--pp-subtle); }
.chip {
  display: inline-flex;
  align-items: center;
  padding: 6px 10px;
  background: var(--pp-primary-soft);
  color: var(--pp-primary);
  border-radius: 999px;
  font-weight: 700;
}
.pp-featured-slot .product-layout { margin-bottom: 18px; }
.pp-featured-slot .module-products,
.pp-featured-slot .products { width: 100%; }
@media (max-width: 900px) {
  .pp-hero { grid-template-columns: 1fr; }
  .pp-hero-badges { grid-template-columns: repeat(2, minmax(0,1fr)); }
}
@media (max-width: 640px) {
  .pp-hero-shell { padding: 22px 12px; }
  .pp-hero-text h1 { font-size: 26px; }
  .pp-hero-text .subhead { font-size: 15px; }
  .pp-hero-badges { grid-template-columns: 1fr; }
}
</style>

<script>
// Lazy-load non-critical home images to improve initial paint.
document.addEventListener('DOMContentLoaded', function() {
  var home = document.querySelector('#common-home');
  if (!home) return;
  var imgs = home.querySelectorAll('img:not([loading])');
  imgs.forEach(function(img) {
    img.setAttribute('loading', 'lazy');
    img.setAttribute('decoding', 'async');
  });
});
</script>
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
        return array (  168 => 76,  164 => 75,  161 => 74,  154 => 71,  150 => 69,  144 => 66,  141 => 65,  139 => 64,  136 => 63,  130 => 60,  127 => 59,  125 => 58,  120 => 57,  117 => 56,  114 => 55,  111 => 54,  108 => 53,  105 => 52,  102 => 51,  99 => 50,  97 => 49,  93 => 48,  90 => 47,  88 => 46,  41 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/home.twig", "");
    }
}
