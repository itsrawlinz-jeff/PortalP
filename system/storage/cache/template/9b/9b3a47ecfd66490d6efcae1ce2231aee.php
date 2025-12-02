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
class __TwigTemplate_885399ea312e9fae720225be789f57fc extends Template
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

";
        // line 25
        if (($context["content_top"] ?? null)) {
            // line 26
            echo "<div class=\"pp-section pp-reveal\">
  <div class=\"pp-section-header\">
    <h2>Featured picks</h2>
    <p>Handpicked best sellers and fresh arrivals.</p>
  </div>
  <div class=\"pp-featured-slot\">
    ";
            // line 32
            echo ($context["content_top"] ?? null);
            echo "
  </div>
</div>
";
        }
        // line 36
        echo "
<div class=\"pp-quick-tiles\">
  <div class=\"tile\">
    <h3>Skin routines</h3>
    <p>Acne, hyperpigmentation, dryness — curated picks that actually work.</p>
    <a href=\"index.php?route=product/search&search=acne\" class=\"tile-link\">Shop acne care →</a>
  </div>
  <div class=\"tile\">
    <h3>Supplements</h3>
    <p>Immunity, energy, prenatal & kids. Verified by pharmacists.</p>
    <a href=\"index.php?route=product/search&search=vitamin\" class=\"tile-link\">Browse vitamins →</a>
  </div>
  <div class=\"tile\">
    <h3>Devices & tests</h3>
    <p>Thermometers, glucometers, masks, first-aid essentials.</p>
    <a href=\"index.php?route=product/search&search=device\" class=\"tile-link\">Shop devices →</a>
  </div>
  <div class=\"tile\">
    <h3>Talk to a pharmacist</h3>
    <p>Need advice? Chat on WhatsApp and get the right product faster.</p>
    <a href=\"https://wa.me/254712345678?text=Hi%20Portal%20Pharmacy%2C%20I%20need%20assistance\" class=\"tile-link\">Open WhatsApp →</a>
  </div>
</div>

<div class=\"pp-section pp-reveal\">
  <div class=\"pp-section-header\">
    <h2>Shop by need</h2>
    <p>Faster paths to what you want, curated by our pharmacists.</p>
  </div>
  <div class=\"pp-need-grid\">
    <a class=\"need-card\" href=\"index.php?route=product/search&search=anti+aging\">
      <div class=\"need-title\">Anti-aging</div>
      <p>Retinol, peptides, vitamin C, sunscreens.</p>
    </a>
    <a class=\"need-card\" href=\"index.php?route=product/search&search=hyperpigmentation\">
      <div class=\"need-title\">Hyperpigmentation</div>
      <p>Niacinamide, azelaic, tranexamic blends.</p>
    </a>
    <a class=\"need-card\" href=\"index.php?route=product/search&search=immunity\">
      <div class=\"need-title\">Immunity</div>
      <p>Vitamin C, zinc, probiotics, kids immunity.</p>
    </a>
    <a class=\"need-card\" href=\"index.php?route=product/search&search=baby+care\">
      <div class=\"need-title\">Baby & Mum</div>
      <p>Diapers, wipes, nursing support, gentle skincare.</p>
    </a>
    <a class=\"need-card\" href=\"index.php?route=product/search&search=devices\">
      <div class=\"need-title\">Devices & Tests</div>
      <p>Glucometers, thermometers, masks, first aid.</p>
    </a>
    <a class=\"need-card\" href=\"index.php?route=product/search&search=perfume\">
      <div class=\"need-title\">Fragrance</div>
      <p>Signature scents for men & women.</p>
    </a>
  </div>
</div>

<div class=\"pp-section pp-reveal\">
  <div class=\"pp-section-header\">
    <h2>Trending collections</h2>
    <p>Fresh arrivals and customer favorites this week.</p>
  </div>
  <div class=\"pp-collection-grid\">
    <a class=\"collection-card\" href=\"index.php?route=product/search&search=vitamin+c\">
      <div class=\"collection-meta\">
        <span class=\"chip\">Glow</span>
        <span class=\"collection-title\">Vitamin C essentials</span>
        <p>Serums, cleansers, brightening combos.</p>
      </div>
    </a>
    <a class=\"collection-card\" href=\"index.php?route=product/search&search=retinol\">
      <div class=\"collection-meta\">
        <span class=\"chip\">Night care</span>
        <span class=\"collection-title\">Retinol & repair</span>
        <p>Gentle starters to pro-grade blends.</p>
      </div>
    </a>
    <a class=\"collection-card\" href=\"index.php?route=product/search&search=omega\">
      <div class=\"collection-meta\">
        <span class=\"chip\">Wellness</span>
        <span class=\"collection-title\">Omega & heart health</span>
        <p>Fish oil, krill, vegan omegas.</p>
      </div>
    </a>
    <a class=\"collection-card\" href=\"index.php?route=product/search&search=sunscreen\">
      <div class=\"collection-meta\">
        <span class=\"chip\">Protection</span>
        <span class=\"collection-title\">Sunscreens</span>
        <p>Mineral, chemical, tinted SPFs.</p>
      </div>
    </a>
  </div>
</div>

";
        // line 130
        if ((((($context["content_top"] ?? null) || ($context["content_bottom"] ?? null)) || ($context["column_left"] ?? null)) || ($context["column_right"] ?? null))) {
            // line 131
            echo "<div id=\"common-home\" class=\"container\">
  <div class=\"row\">";
            // line 132
            echo ($context["column_left"] ?? null);
            echo "
    ";
            // line 133
            if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
                // line 134
                echo "    ";
                $context["class"] = "col-sm-6";
                // line 135
                echo "    ";
            } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
                // line 136
                echo "    ";
                $context["class"] = "col-sm-9";
                // line 137
                echo "    ";
            } else {
                // line 138
                echo "    ";
                $context["class"] = "col-sm-12";
                // line 139
                echo "    ";
            }
            // line 140
            echo "    ";
            if ((($context["content_top"] ?? null) || ($context["content_bottom"] ?? null))) {
                // line 141
                echo "    <div id=\"content\" class=\"";
                echo ($context["class"] ?? null);
                echo "\">";
                echo ($context["content_bottom"] ?? null);
                echo "</div>
    ";
            }
            // line 143
            echo "    ";
            echo ($context["column_right"] ?? null);
            echo "</div>
</div>
";
        }
        // line 146
        echo "
";
        // line 147
        echo twig_get_attribute($this->env, $this->source, ($context["j3"] ?? null), "loadController", ["journal3/seo/rich_snippets"], "method", false, false, false, 147);
        echo "
";
        // line 148
        echo ($context["footer"] ?? null);
        echo "

<style>
:root {
  --pp-primary: #0c7a77;
  --pp-accent: #f0f8f8;
  --pp-ink: #0a2233;
  --pp-subtle: #5a6a75;
  --pp-radius: 18px;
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
        return array (  234 => 148,  230 => 147,  227 => 146,  220 => 143,  212 => 141,  209 => 140,  206 => 139,  203 => 138,  200 => 137,  197 => 136,  194 => 135,  191 => 134,  189 => 133,  185 => 132,  182 => 131,  180 => 130,  84 => 36,  77 => 32,  69 => 26,  67 => 25,  41 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "journal3/template/common/home.twig", "");
    }
}
