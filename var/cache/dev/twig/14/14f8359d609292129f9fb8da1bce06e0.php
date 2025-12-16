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

/* base.html.twig */
class __TwigTemplate_a80a2cd8b52d4c5d91e8ba63b1f5a474 extends Template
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
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css\" rel=\"stylesheet\">
    <link rel=\"shortcut icon\" href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("GeEvent_logo_img.png"), "html", null, true);
        yield "\" type=\"image/png\">
    <style>
        html, body{
            height: 100%;
            margin: 0;
        }

        .dropdown-item {
            white-space: nowrap; 
            overflow: hidden;
            text-overflow: ellipsis; 
            display: block; 
        }
    </style>
    ";
        // line 23
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 24
        yield "</head>
<body class=\"d-flex flex-column min-vh-100 bg-light\">
    <nav class=\"navbar navbar-expand-lg navbar-light bg-white shadow-sm\">
        <div class=\"container\">
            <a class=\"navbar-brand d-flex align-items-center\" href=\"/\">
                <img src=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("GeEvent_logo_img.png"), "html", null, true);
        yield "\" alt=\"Ge'Event logo\" height=\"70\" class=\"me-2\">
            </a>
            
            <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarContent\">
                <span class=\"navbar-toggler-icon\"></span>
            </button>
            
            <div id=\"navbarContent\" class=\"collapse navbar-collapse w-100\">
                
                <div class=\"d-lg-flex w-100 align-items-center\">

                    <form role=\"search\" action=\"";
        // line 40
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_events");
        yield "\" method=\"get\" style=\"min-width: 300px;\">
                        <div style=\"position: relative; margin-bottom: 0;\"> 
                            <div class=\"input-group input-group-sm\">
                                <input class=\"form-control border-0 bg-light\" type=\"search\" placeholder=\"Rechercher un événement...\" name=\"search\" id=\"search\" value=\"";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("search", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 43, $this->source); })()), "")) : ("")), "html", null, true);
        yield "\"> 
                                <button class=\"btn btn-primary\" type=\"submit\" title=\"Rechercher\">
                                    <i class=\"bi bi-search\"></i>
                                </button>
                            </div>
                            
                            <div id=\"results\" class=\"dropdown-menu\" style=\"width: 100%;\"></div>
                        </div>
                    </form>

                    <ul class=\"navbar-nav mx-auto mb-2 mb-lg-0\">
                        <li class=\"nav-item\"><a href=\"";
        // line 54
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"nav-link text-dark\">Accueil</a></li>
                        <li class=\"nav-item\"><a href=\"";
        // line 55
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_annonces");
        yield "\" class=\"nav-link text-dark\">Annonces</a></li>
                        <li class=\"nav-item\"><a href=\"";
        // line 56
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_events");
        yield "\" class=\"nav-link text-dark\">Events</a></li>
                        <li class=\"nav-item\"><a href=\"";
        // line 57
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_events", ["display" => "c"]);
        yield "\" class=\"nav-link text-dark\">Carte</a></li>
                        <li class=\"nav-item\"><a href=\"";
        // line 58
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_sponsors");
        yield "\" class=\"nav-link text-dark\">Sponsors</a></li>
                    </ul>
                    ";
        // line 60
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 60, $this->source); })()), "user", [], "any", false, false, false, 60)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 61
            yield "                        <div class=\"dropdown\">
                            <a href=\"#\" class=\"btn btn-primary dropdown-toggle d-flex align-items-center\" role=\"button\" data-bs-toggle=\"dropdown\">
                                <i class=\"bi bi-person-circle me-2\"></i>
                                Bonjour, ";
            // line 64
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 64, $this->source); })()), "user", [], "any", false, false, false, 64), "username", [], "any", false, false, false, 64), "html", null, true);
            yield "
                            </a>
                            <ul class=\"dropdown-menu dropdown-menu-end\">
                                <li><a class=\"dropdown-item\" href=\"";
            // line 67
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile");
            yield "\"><i class=\"bi bi-gear-fill me-2\"></i> Mon profil</a></li>
                                ";
            // line 68
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 69
                yield "                                    <li><a class=\"dropdown-item\" href=\"";
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin");
                yield "\"><i class=\"bi bi-shield-lock-fill me-2\"></i> Administration</a></li>
                                ";
            }
            // line 71
            yield "                                <li><hr class=\"dropdown-divider\"></li>
                                <li><a class=\"dropdown-item text-danger\" href=\"";
            // line 72
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\"><i class=\"bi bi-box-arrow-right me-2\"></i> Déconnexion</a></li>
                            </ul>
                        </div>
                    ";
        } else {
            // line 76
            yield "                        <div class=\"hstack gap-3\">
                            <a href=\"";
            // line 77
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"btn btn-outline-primary d-flex align-items-center\">
                                <i class=\"bi bi-person-fill me-2\"></i>
                                Connexion
                            </a>
                            <div class=\"vr\"></div>
                            <a href=\"";
            // line 82
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
            yield "\" class=\"btn btn-secondary d-flex align-items-center\">
                                <i class=\"bi bi-person-plus-fill me-2\"></i>
                                Inscription
                            </a>
                        </div>
                    ";
        }
        // line 88
        yield "                </div>
            </div>
        </div>
    </nav>
    <div class=\"container\">
        ";
        // line 93
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 93, $this->source); })()), "user", [], "any", false, false, false, 93)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 94
            yield "            ";
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 94, $this->source); })()), "user", [], "any", false, false, false, 94), "verified", [], "any", false, false, false, 94)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 95
                yield "                <div class=\"alert alert-warning alert-dismissible fade show mt-3\" role=\"alert\">
                    Veuillez vérfifier votre e-mail en cliquant sur le lien qui vous a été envoyé dans ";
                // line 96
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 96, $this->source); })()), "user", [], "any", false, false, false, 96), "email", [], "any", false, false, false, 96), "html", null, true);
                yield "
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                </div>
            ";
            }
            // line 100
            yield "        ";
        }
        // line 101
        yield "        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 101, $this->source); })()), "flashes", [], "any", false, false, false, 101));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 102
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 103
                yield "                <div class=\"alert alert-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true);
                yield " alert-dismissible fade show mt-3\" role=\"alert\">
                    ";
                // line 104
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 108
            yield "        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 109
        yield "    </div>
    <main class=\"container py-4\">
        ";
        // line 111
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 112
        yield "    </main>
    <footer class=\"bg-dark text-white text-center py-3 mt-auto\">
        <p class=\"mb-0\">&copy; ";
        // line 114
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " - Ge'Event</p>
        <div><a href=\"";
        // line 115
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cgu");
        yield "\">Conditions générales d'utilisation</a></div>
    </footer>
    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js\"></script>
    <script src=\"";
        // line 118
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("ajax_searchbar.js"), "html", null, true);
        yield "\"></script>
    ";
        // line 119
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 120
        yield "</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 6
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

        yield "LAB-I*";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 23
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 111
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 119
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  363 => 119,  341 => 111,  319 => 23,  296 => 6,  283 => 120,  281 => 119,  277 => 118,  271 => 115,  267 => 114,  263 => 112,  261 => 111,  257 => 109,  251 => 108,  241 => 104,  236 => 103,  231 => 102,  226 => 101,  223 => 100,  216 => 96,  213 => 95,  210 => 94,  208 => 93,  201 => 88,  192 => 82,  184 => 77,  181 => 76,  174 => 72,  171 => 71,  165 => 69,  163 => 68,  159 => 67,  153 => 64,  148 => 61,  146 => 60,  141 => 58,  137 => 57,  133 => 56,  129 => 55,  125 => 54,  111 => 43,  105 => 40,  91 => 29,  84 => 24,  82 => 23,  65 => 9,  59 => 6,  52 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <title>{% block title %}LAB-I*{% endblock %}</title>
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css\" rel=\"stylesheet\">
    <link rel=\"shortcut icon\" href=\"{{ asset('GeEvent_logo_img.png') }}\" type=\"image/png\">
    <style>
        html, body{
            height: 100%;
            margin: 0;
        }

        .dropdown-item {
            white-space: nowrap; 
            overflow: hidden;
            text-overflow: ellipsis; 
            display: block; 
        }
    </style>
    {% block stylesheets %}{% endblock %}
</head>
<body class=\"d-flex flex-column min-vh-100 bg-light\">
    <nav class=\"navbar navbar-expand-lg navbar-light bg-white shadow-sm\">
        <div class=\"container\">
            <a class=\"navbar-brand d-flex align-items-center\" href=\"/\">
                <img src=\"{{ asset('GeEvent_logo_img.png') }}\" alt=\"Ge'Event logo\" height=\"70\" class=\"me-2\">
            </a>
            
            <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarContent\">
                <span class=\"navbar-toggler-icon\"></span>
            </button>
            
            <div id=\"navbarContent\" class=\"collapse navbar-collapse w-100\">
                
                <div class=\"d-lg-flex w-100 align-items-center\">

                    <form role=\"search\" action=\"{{ path('app_events') }}\" method=\"get\" style=\"min-width: 300px;\">
                        <div style=\"position: relative; margin-bottom: 0;\"> 
                            <div class=\"input-group input-group-sm\">
                                <input class=\"form-control border-0 bg-light\" type=\"search\" placeholder=\"Rechercher un événement...\" name=\"search\" id=\"search\" value=\"{{ search|default(\"\") }}\"> 
                                <button class=\"btn btn-primary\" type=\"submit\" title=\"Rechercher\">
                                    <i class=\"bi bi-search\"></i>
                                </button>
                            </div>
                            
                            <div id=\"results\" class=\"dropdown-menu\" style=\"width: 100%;\"></div>
                        </div>
                    </form>

                    <ul class=\"navbar-nav mx-auto mb-2 mb-lg-0\">
                        <li class=\"nav-item\"><a href=\"{{ path('app_home') }}\" class=\"nav-link text-dark\">Accueil</a></li>
                        <li class=\"nav-item\"><a href=\"{{ path('app_annonces') }}\" class=\"nav-link text-dark\">Annonces</a></li>
                        <li class=\"nav-item\"><a href=\"{{ path('app_events') }}\" class=\"nav-link text-dark\">Events</a></li>
                        <li class=\"nav-item\"><a href=\"{{ path('app_events', {display: 'c'}) }}\" class=\"nav-link text-dark\">Carte</a></li>
                        <li class=\"nav-item\"><a href=\"{{ path('app_sponsors') }}\" class=\"nav-link text-dark\">Sponsors</a></li>
                    </ul>
                    {% if app.user %}
                        <div class=\"dropdown\">
                            <a href=\"#\" class=\"btn btn-primary dropdown-toggle d-flex align-items-center\" role=\"button\" data-bs-toggle=\"dropdown\">
                                <i class=\"bi bi-person-circle me-2\"></i>
                                Bonjour, {{ app.user.username }}
                            </a>
                            <ul class=\"dropdown-menu dropdown-menu-end\">
                                <li><a class=\"dropdown-item\" href=\"{{ path('app_profile') }}\"><i class=\"bi bi-gear-fill me-2\"></i> Mon profil</a></li>
                                {% if is_granted('ROLE_ADMIN') %}
                                    <li><a class=\"dropdown-item\" href=\"{{ path('admin') }}\"><i class=\"bi bi-shield-lock-fill me-2\"></i> Administration</a></li>
                                {% endif %}
                                <li><hr class=\"dropdown-divider\"></li>
                                <li><a class=\"dropdown-item text-danger\" href=\"{{ path('app_logout') }}\"><i class=\"bi bi-box-arrow-right me-2\"></i> Déconnexion</a></li>
                            </ul>
                        </div>
                    {% else %}
                        <div class=\"hstack gap-3\">
                            <a href=\"{{ path('app_login') }}\" class=\"btn btn-outline-primary d-flex align-items-center\">
                                <i class=\"bi bi-person-fill me-2\"></i>
                                Connexion
                            </a>
                            <div class=\"vr\"></div>
                            <a href=\"{{ path('app_register') }}\" class=\"btn btn-secondary d-flex align-items-center\">
                                <i class=\"bi bi-person-plus-fill me-2\"></i>
                                Inscription
                            </a>
                        </div>
                    {% endif %}
                </div>
            </div>
        </div>
    </nav>
    <div class=\"container\">
        {% if app.user %}
            {% if not app.user.verified %}
                <div class=\"alert alert-warning alert-dismissible fade show mt-3\" role=\"alert\">
                    Veuillez vérfifier votre e-mail en cliquant sur le lien qui vous a été envoyé dans {{app.user.email}}
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                </div>
            {% endif %}
        {% endif %}
        {% for label, messages in app.flashes %}
            {% for message in messages %}
                <div class=\"alert alert-{{ label }} alert-dismissible fade show mt-3\" role=\"alert\">
                    {{ message }}
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                </div>
            {% endfor %}
        {% endfor %}
    </div>
    <main class=\"container py-4\">
        {% block body %}{% endblock %}
    </main>
    <footer class=\"bg-dark text-white text-center py-3 mt-auto\">
        <p class=\"mb-0\">&copy; {{ 'now'|date('Y') }} - Ge'Event</p>
        <div><a href=\"{{path('app_cgu')}}\">Conditions générales d'utilisation</a></div>
    </footer>
    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js\"></script>
    <script src=\"{{asset('ajax_searchbar.js')}}\"></script>
    {% block javascripts %}{% endblock %}
</body>
</html>
", "base.html.twig", "/working/bena0167/sae-si-geevent/templates/base.html.twig");
    }
}
