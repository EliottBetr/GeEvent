<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* events/show.html.twig */
class __TwigTemplate_5dbf5f56f5a19a4a68e73790bff0ed0f extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "events/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "events/show.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 3, $this->source); })()), "title", [], "any", false, false, false, 3), "html", null, true);
        yield " | Détails de l'événement";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 6
        yield "    <link rel=\"stylesheet\" href=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\" integrity=\"sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=\" crossorigin=\"\" />
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 10
        yield "    <div class=\"text-center\">
        <h1 class=\"display-10 text-primary fw-bold mb-4\">";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 11, $this->source); })()), "title", [], "any", false, false, false, 11), "html", null, true);
        yield "</h1>
    </div>

    <div class=\"row g-4\">
        <div class=\"col-lg-6 d-flex flex-column\">
            <div class=\"card shadow-sm rounded p-4 d-flex flex-column justify-content-between overflow-hidden\">
                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-lightbulb text-primary me-3 fs-5\"></i>
                    <div>
                        <strong>Type d'évenement :</strong><br>
                        ";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 21, $this->source); })()), "type", [], "any", false, false, false, 21), "value", [], "any", false, false, false, 21), "html", null, true);
        yield "
                    </div>
                </div>

                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-calendar-event text-primary me-3 fs-5\"></i>
                    <div>
                        <strong>Période :</strong><br>
                        Du ";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extra\Intl\IntlExtension']->formatDateTime($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 29, $this->source); })()), "startDatetime", [], "any", false, false, false, 29), "medium", "short", "", null, "gregorian", "fr"), "html", null, true);
        yield "
                        au ";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extra\Intl\IntlExtension']->formatDateTime($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 30, $this->source); })()), "endDatetime", [], "any", false, false, false, 30), "medium", "short", "", null, "gregorian", "fr"), "html", null, true);
        yield "
                    </div>
                </div>

                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-geo-alt-fill text-danger me-3 fs-5\"></i>
                    <div>
                        <strong>Localisation :</strong><br>
                        ";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 38, $this->source); })()), "address", [], "any", false, false, false, 38), "html", null, true);
        yield "
                    </div>
                </div>

                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-people-fill text-success me-3 fs-5\"></i>
                    <div>
                        <strong>Participants :</strong><br>
                        ";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 46, $this->source); })()), "participants", [], "any", false, false, false, 46)), "html", null, true);
        yield " participants
                    </div>
                </div>

                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-person-circle me-3 fs-5\"></i>
                    <div>
                        <strong>Organisé par :</strong><br>
                        ";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 54, $this->source); })()), "createdBy", [], "any", false, false, false, 54), "username", [], "any", false, false, false, 54), "html", null, true);
        yield "
                    </div>
                </div>

                <div class=\"align-items-start\">
                    <div class=\"d-flex align-items-start\">
                        <i class=\"bi bi-star-fill text-warning me-3 fs-5\"></i>
                        <div>
                            <strong>Sponsors :</strong><br>
                        </div>
                    </div>

                    <div class=\"grow\">
                        ";
        // line 67
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 67, $this->source); })()), "sponsors", [], "any", false, false, false, 67))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 68
            yield "                            <div class=\"d-flex gap-3 align-items-center py-3 overflow-x-auto flex-nowrap w-100\">
                                ";
            // line 69
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 69, $this->source); })()), "sponsors", [], "any", false, false, false, 69));
            foreach ($context['_seq'] as $context["_key"] => $context["sponsor"]) {
                // line 70
                yield "                                    <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sponsor"], "websiteurl", [], "any", false, false, false, 70), "html", null, true);
                yield "\" target=\"_blank\"
                                    class=\"text-decoration-none bg-light rounded p-2 d-flex align-items-center justify-content-start shadow-sm\"
                                    style=\"min-width: 160px;\">
                                        <img
                                            src=\"";
                // line 74
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_sponsors_logo", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["sponsor"], "id", [], "any", false, false, false, 74)]), "html", null, true);
                yield "\"
                                            alt=\"";
                // line 75
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sponsor"], "name", [], "any", false, false, false, 75), "html", null, true);
                yield "\"
                                            class=\"rounded-circle border me-2\"
                                            style=\"width: 50px; height: 50px; object-fit: cover;\">
                                        <span class=\"fw-semibold text-dark text-truncate\">";
                // line 78
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sponsor"], "name", [], "any", false, false, false, 78), "html", null, true);
                yield "</span>
                                    </a>
                                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['sponsor'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 81
            yield "                            </div>
                        ";
        } else {
            // line 83
            yield "                            Aucun sponsor
                        ";
        }
        // line 85
        yield "                    </div>
                </div>

                <div class=\"mt-3\">
                    <h5 class=\"fw-bold mb-2 text-primary\">Description</h5>
                    <p class=\"text-muted\">";
        // line 90
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 90, $this->source); })()), "description", [], "any", false, false, false, 90);
        yield "</p>
                </div>

                ";
        // line 93
        $context["now"] = $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y-m-d H:i:s");
        // line 94
        yield "                ";
        $context["end"] = $this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 94, $this->source); })()), "endDatetime", [], "any", false, false, false, 94), "Y-m-d H:i:s");
        // line 95
        yield "                ";
        $context["isPast"] = ((isset($context["end"]) || array_key_exists("end", $context) ? $context["end"] : (function () { throw new RuntimeError('Variable "end" does not exist.', 95, $this->source); })()) < (isset($context["now"]) || array_key_exists("now", $context) ? $context["now"] : (function () { throw new RuntimeError('Variable "now" does not exist.', 95, $this->source); })()));
        // line 96
        yield "
                ";
        // line 97
        if ((($tmp =  !(isset($context["isPast"]) || array_key_exists("isPast", $context) ? $context["isPast"] : (function () { throw new RuntimeError('Variable "isPast" does not exist.', 97, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 98
            yield "                    ";
            if ((($tmp = (isset($context["hasJoined"]) || array_key_exists("hasJoined", $context) ? $context["hasJoined"] : (function () { throw new RuntimeError('Variable "hasJoined" does not exist.', 98, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 99
                yield "                        <hr>
                        <div class=\"d-flex justify-content-center\">
                            <a href=\"";
                // line 101
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_events_leave", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 101, $this->source); })()), "id", [], "any", false, false, false, 101)]), "html", null, true);
                yield "\" class=\"btn btn-outline-danger d-flex align-items-center\">
                                <i class=\"bi bi-box-arrow-in-right me-2\"></i>
                                Quitter l'évènement
                            </a>
                        </div>
                    ";
            } else {
                // line 107
                yield "                        <hr>
                        <div class=\"d-flex justify-content-center\">
                            <a href=\"";
                // line 109
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_events_join", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 109, $this->source); })()), "id", [], "any", false, false, false, 109)]), "html", null, true);
                yield "\" class=\"btn btn-outline-primary d-flex align-items-center\">
                                <i class=\"bi bi-box-arrow-in-right me-2\"></i>
                                Rejoindre l'évènement
                            </a>
                        </div>
                    ";
            }
            // line 115
            yield "                ";
        } else {
            // line 116
            yield "                    <div class=\"alert alert-danger text-center mt-3\">
                        Cet évènement est terminé.
                    </div>
                ";
        }
        // line 120
        yield "            </div>
        </div>
        <div class=\"col-lg-6 d-flex flex-column\">
            <div class=\"ratio ratio-16x9 mb-3 rounded shadow-sm\">
                <img src=\"";
        // line 124
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 124, $this->source); })()), "cover", [], "any", false, false, false, 124)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_events_cover", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 124, $this->source); })()), "id", [], "any", false, false, false, 124)]), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("default_cover.png"), "html", null, true)));
        yield "\" class=\"card-img-top rounded\" alt=\"Image de couverture de l'événement ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 124, $this->source); })()), "title", [], "any", false, false, false, 124), "html", null, true);
        yield "\">
            </div>

            <div id=\"map\" class=\"flex-grow-1 shadow rounded\" style=\"min-height:400px;\"></div>
        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 132
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 133
        yield "    <script src=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.js\" integrity=\"sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=\" crossorigin=\"\"></script>
    <script>
        const map = L.map('map').setView([";
        // line 135
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 135, $this->source); })()), "latitude", [], "any", false, false, false, 135), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 135, $this->source); })()), "longitude", [], "any", false, false, false, 135), "html", null, true);
        yield "], 15);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            minZoom: 10,
            maxZoom: 18,
            attribution: '&copy; <a href=\"http://www.openstreetmap.org/copyright\">OpenStreetMap</a>'
        }).addTo(map);
        L.marker([";
        // line 141
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 141, $this->source); })()), "latitude", [], "any", false, false, false, 141), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["event"]) || array_key_exists("event", $context) ? $context["event"] : (function () { throw new RuntimeError('Variable "event" does not exist.', 141, $this->source); })()), "longitude", [], "any", false, false, false, 141), "html", null, true);
        yield "]).addTo(map)
            .bindPopup(\"C'est ici !\")
            .openPopup()
            .on('click', function(e) {
                map.setView(e.latlng, map.getZoom() < 15 ? 15 : map.getZoom() , { animate: true });
            });
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "events/show.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  370 => 141,  359 => 135,  355 => 133,  342 => 132,  322 => 124,  316 => 120,  310 => 116,  307 => 115,  298 => 109,  294 => 107,  285 => 101,  281 => 99,  278 => 98,  276 => 97,  273 => 96,  270 => 95,  267 => 94,  265 => 93,  259 => 90,  252 => 85,  248 => 83,  244 => 81,  235 => 78,  229 => 75,  225 => 74,  217 => 70,  213 => 69,  210 => 68,  208 => 67,  192 => 54,  181 => 46,  170 => 38,  159 => 30,  155 => 29,  144 => 21,  131 => 11,  128 => 10,  115 => 9,  103 => 6,  90 => 5,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ event.title }} | Détails de l'événement{% endblock %}

{% block stylesheets %}
    <link rel=\"stylesheet\" href=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\" integrity=\"sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=\" crossorigin=\"\" />
{% endblock %}

{% block body %}
    <div class=\"text-center\">
        <h1 class=\"display-10 text-primary fw-bold mb-4\">{{ event.title }}</h1>
    </div>

    <div class=\"row g-4\">
        <div class=\"col-lg-6 d-flex flex-column\">
            <div class=\"card shadow-sm rounded p-4 d-flex flex-column justify-content-between overflow-hidden\">
                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-lightbulb text-primary me-3 fs-5\"></i>
                    <div>
                        <strong>Type d'évenement :</strong><br>
                        {{ event.type.value }}
                    </div>
                </div>

                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-calendar-event text-primary me-3 fs-5\"></i>
                    <div>
                        <strong>Période :</strong><br>
                        Du {{ event.startDatetime|format_datetime('medium', 'short', locale: 'fr') }}
                        au {{ event.endDatetime|format_datetime('medium', 'short', locale: 'fr') }}
                    </div>
                </div>

                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-geo-alt-fill text-danger me-3 fs-5\"></i>
                    <div>
                        <strong>Localisation :</strong><br>
                        {{ event.address }}
                    </div>
                </div>

                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-people-fill text-success me-3 fs-5\"></i>
                    <div>
                        <strong>Participants :</strong><br>
                        {{ event.participants|length }} participants
                    </div>
                </div>

                <div class=\"d-flex align-items-start mb-3\">
                    <i class=\"bi bi-person-circle me-3 fs-5\"></i>
                    <div>
                        <strong>Organisé par :</strong><br>
                        {{ event.createdBy.username }}
                    </div>
                </div>

                <div class=\"align-items-start\">
                    <div class=\"d-flex align-items-start\">
                        <i class=\"bi bi-star-fill text-warning me-3 fs-5\"></i>
                        <div>
                            <strong>Sponsors :</strong><br>
                        </div>
                    </div>

                    <div class=\"grow\">
                        {% if event.sponsors is not empty %}
                            <div class=\"d-flex gap-3 align-items-center py-3 overflow-x-auto flex-nowrap w-100\">
                                {% for sponsor in event.sponsors %}
                                    <a href=\"{{ sponsor.websiteurl }}\" target=\"_blank\"
                                    class=\"text-decoration-none bg-light rounded p-2 d-flex align-items-center justify-content-start shadow-sm\"
                                    style=\"min-width: 160px;\">
                                        <img
                                            src=\"{{ path('app_sponsors_logo', {id: sponsor.id}) }}\"
                                            alt=\"{{ sponsor.name }}\"
                                            class=\"rounded-circle border me-2\"
                                            style=\"width: 50px; height: 50px; object-fit: cover;\">
                                        <span class=\"fw-semibold text-dark text-truncate\">{{ sponsor.name }}</span>
                                    </a>
                                {% endfor %}
                            </div>
                        {% else %}
                            Aucun sponsor
                        {% endif %}
                    </div>
                </div>

                <div class=\"mt-3\">
                    <h5 class=\"fw-bold mb-2 text-primary\">Description</h5>
                    <p class=\"text-muted\">{{ event.description|raw }}</p>
                </div>

                {% set now = 'now'|date('Y-m-d H:i:s') %}
                {% set end = event.endDatetime|date('Y-m-d H:i:s') %}
                {% set isPast = end < now %}

                {% if not isPast %}
                    {% if hasJoined %}
                        <hr>
                        <div class=\"d-flex justify-content-center\">
                            <a href=\"{{ path('app_events_leave', {id: event.id}) }}\" class=\"btn btn-outline-danger d-flex align-items-center\">
                                <i class=\"bi bi-box-arrow-in-right me-2\"></i>
                                Quitter l'évènement
                            </a>
                        </div>
                    {% else %}
                        <hr>
                        <div class=\"d-flex justify-content-center\">
                            <a href=\"{{ path('app_events_join', {id: event.id}) }}\" class=\"btn btn-outline-primary d-flex align-items-center\">
                                <i class=\"bi bi-box-arrow-in-right me-2\"></i>
                                Rejoindre l'évènement
                            </a>
                        </div>
                    {% endif %}
                {% else %}
                    <div class=\"alert alert-danger text-center mt-3\">
                        Cet évènement est terminé.
                    </div>
                {% endif %}
            </div>
        </div>
        <div class=\"col-lg-6 d-flex flex-column\">
            <div class=\"ratio ratio-16x9 mb-3 rounded shadow-sm\">
                <img src=\"{{event.cover ? path('app_events_cover', {id: event.id}) : asset('default_cover.png')}}\" class=\"card-img-top rounded\" alt=\"Image de couverture de l'événement {{ event.title }}\">
            </div>

            <div id=\"map\" class=\"flex-grow-1 shadow rounded\" style=\"min-height:400px;\"></div>
        </div>
    </div>
{% endblock %}

{% block javascripts %}
    <script src=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.js\" integrity=\"sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=\" crossorigin=\"\"></script>
    <script>
        const map = L.map('map').setView([{{ event.latitude }}, {{ event.longitude }}], 15);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            minZoom: 10,
            maxZoom: 18,
            attribution: '&copy; <a href=\"http://www.openstreetmap.org/copyright\">OpenStreetMap</a>'
        }).addTo(map);
        L.marker([{{ event.latitude }}, {{ event.longitude }}]).addTo(map)
            .bindPopup(\"C'est ici !\")
            .openPopup()
            .on('click', function(e) {
                map.setView(e.latlng, map.getZoom() < 15 ? 15 : map.getZoom() , { animate: true });
            });
    </script>
{% endblock %}
", "events/show.html.twig", "/working/bena0167/sae-si-geevent/templates/events/show.html.twig");
    }
}
