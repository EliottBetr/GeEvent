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

/* events/_events_list.html.twig */
class __TwigTemplate_77bb97776aa38f94cc9ed22c6b6df98f extends Template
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

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "events/_events_list.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "events/_events_list.html.twig"));

        // line 1
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["events"]) || array_key_exists("events", $context) ? $context["events"] : (function () { throw new RuntimeError('Variable "events" does not exist.', 1, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["event"]) {
            // line 2
            yield "    <div class=\"col\">
        <div class=\"card h-100 shadow-sm hover-shadow transition-shadow\">
            <div class=\"ratio ratio-16x9\">
                <img src=\"";
            // line 5
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["event"], "cover", [], "any", false, false, false, 5)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_events_cover", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["event"], "id", [], "any", false, false, false, 5)]), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("default_cover.png"), "html", null, true)));
            yield "\" class=\"card-img-top\" alt=\"Image de couverture de l'événement ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "title", [], "any", false, false, false, 5), "html", null, true);
            yield "\">
            </div>                    
            <div class=\"card-body d-flex flex-column\">
                <div class=\"d-flex justify-content-between align-items-start mb-3\">
                    <h5 class=\"card-title mb-0\">
                        <a href=\"";
            // line 10
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_events_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["event"], "id", [], "any", false, false, false, 10)]), "html", null, true);
            yield "\"
                            class=\"text-decoration-none text-primary fw-bold hovered-underline\">
                            ";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "title", [], "any", false, false, false, 12), "html", null, true);
            yield "
                        </a>
                    </h5>
                    <span class=\"badge rounded-pill text-bg-secondary }}\">
                        ";
            // line 16
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "type", [], "any", false, false, false, 16), "value", [], "any", false, false, false, 16), "html", null, true);
            yield "
                    </span>
                </div>

                <p class=\"card-text text-muted small flex-grow-1\">
                    ";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::slice($this->env->getCharset(), Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "description", [], "any", false, false, false, 21)), 0, 150) . "..."), "html", null, true);
            yield "
                </p>

                <hr class=\"my-3\">

                <div class=\"text-muted small\">
                    <div class=\"d-flex align-items-center mb-2\">
                        <i class=\"bi bi-calendar-event me-2 text-primary\"></i>
                        <div>
                            <div>Du ";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extra\Intl\IntlExtension']->formatDateTime($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "start_datetime", [], "any", false, false, false, 30), "medium", "short", "", null, "gregorian", "fr"), "html", null, true);
            yield " au ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extra\Intl\IntlExtension']->formatDateTime($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "end_datetime", [], "any", false, false, false, 30), "medium", "short", "", null, "gregorian", "fr"), "html", null, true);
            yield "</div>
                        </div>
                    </div>

                    <div class=\"d-flex align-items-center mb-2\">
                        <i class=\"bi bi-people-fill me-2 text-success\"></i>
                        ";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "participants_count", [], "any", false, false, false, 36), "html", null, true);
            yield " participant
                    </div>

                    <div class=\"d-flex align-items-center text-truncate\">
                        <i class=\"bi bi-geo-alt-fill me-2 text-danger\"></i>
                        <span class=\"text-truncate d-block\" style=\"max-width: 250px;\">
                            ";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "address", [], "any", false, false, false, 42), "html", null, true);
            yield "
                        </span>
                    </div>
                </div>

                <div class=\"mt-3 d-flex justify-content-between align-items-center text-muted small\">
                    <span>
                        <i class=\"bi bi-person-circle me-1\"></i>
                        Par <strong>";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "creator_username", [], "any", false, false, false, 50), "html", null, true);
            yield "</strong>
                    </span>
                    <div class=\"text\">
                        <i class=\"bi bi-star-fill text-warning\"></i>
                        ";
            // line 54
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "sponsors_count", [], "any", false, false, false, 54) > 0)) {
                // line 55
                yield "                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "sponsors_count", [], "any", false, false, false, 55), "html", null, true);
                yield " sponsors
                        ";
            } else {
                // line 57
                yield "                                Aucun sponsors
                        ";
            }
            // line 59
            yield "                    </div>
                </div>
            </div>
        </div>
    </div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['event'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "events/_events_list.html.twig";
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
        return array (  149 => 59,  145 => 57,  139 => 55,  137 => 54,  130 => 50,  119 => 42,  110 => 36,  99 => 30,  87 => 21,  79 => 16,  72 => 12,  67 => 10,  57 => 5,  52 => 2,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% for event in events %}
    <div class=\"col\">
        <div class=\"card h-100 shadow-sm hover-shadow transition-shadow\">
            <div class=\"ratio ratio-16x9\">
                <img src=\"{{event.cover ? path('app_events_cover', {id: event.id}) : asset('default_cover.png')}}\" class=\"card-img-top\" alt=\"Image de couverture de l'événement {{ event.title }}\">
            </div>                    
            <div class=\"card-body d-flex flex-column\">
                <div class=\"d-flex justify-content-between align-items-start mb-3\">
                    <h5 class=\"card-title mb-0\">
                        <a href=\"{{ path('app_events_show', {id: event.id}) }}\"
                            class=\"text-decoration-none text-primary fw-bold hovered-underline\">
                            {{ event.title }}
                        </a>
                    </h5>
                    <span class=\"badge rounded-pill text-bg-secondary }}\">
                        {{ event.type.value }}
                    </span>
                </div>

                <p class=\"card-text text-muted small flex-grow-1\">
                    {{ event.description|striptags|slice(0, 150) ~ '...' }}
                </p>

                <hr class=\"my-3\">

                <div class=\"text-muted small\">
                    <div class=\"d-flex align-items-center mb-2\">
                        <i class=\"bi bi-calendar-event me-2 text-primary\"></i>
                        <div>
                            <div>Du {{ event.start_datetime|format_datetime('medium', 'short', locale: 'fr') }} au {{ event.end_datetime|format_datetime('medium', 'short', locale: 'fr') }}</div>
                        </div>
                    </div>

                    <div class=\"d-flex align-items-center mb-2\">
                        <i class=\"bi bi-people-fill me-2 text-success\"></i>
                        {{ event.participants_count }} participant
                    </div>

                    <div class=\"d-flex align-items-center text-truncate\">
                        <i class=\"bi bi-geo-alt-fill me-2 text-danger\"></i>
                        <span class=\"text-truncate d-block\" style=\"max-width: 250px;\">
                            {{ event.address }}
                        </span>
                    </div>
                </div>

                <div class=\"mt-3 d-flex justify-content-between align-items-center text-muted small\">
                    <span>
                        <i class=\"bi bi-person-circle me-1\"></i>
                        Par <strong>{{ event.creator_username }}</strong>
                    </span>
                    <div class=\"text\">
                        <i class=\"bi bi-star-fill text-warning\"></i>
                        {% if event.sponsors_count > 0 %}
                                {{ event.sponsors_count }} sponsors
                        {% else %}
                                Aucun sponsors
                        {% endif %}
                    </div>
                </div>
            </div>
        </div>
    </div>
{% endfor %}", "events/_events_list.html.twig", "/working/bena0167/sae-si-geevent/templates/events/_events_list.html.twig");
    }
}
