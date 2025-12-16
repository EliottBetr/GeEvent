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

/* home/cgu.html.twig */
class __TwigTemplate_f23eb4bd4cde9b590ee154bf2fa72cb9 extends Template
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
            'body' => [$this, 'block_body'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/cgu.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/cgu.html.twig"));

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

        yield "Conditions Générales d'Utilisation - Ge'Event";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div class=\"container my-5\">
    <header class=\"text-center mb-5 p-4 bg-white rounded shadow-sm\">
        <h1 class=\"display-5 fw-bold text-dark\">Conditions Générales d'Utilisation (CGU)</h1>
        <p class=\"lead text-muted\">Règles d'utilisation de la plateforme Ge'Event, développée pour l'association Sacrée Tech.</p>
        <p class=\"text-muted\"><small>Date de dernière mise à jour : 26 novembre 2025</small></p>
    </header>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">1. Objet du Service et Acceptation</h2>
            <p>Ge'Event est une application web dédiée à l'association Sacrée Tech. Son but est de faciliter l'organisation d'événements (Apéros et Meetups), la gestion des inscriptions et la communication avec la communauté tech rémoise.</p>
            <p>L'utilisation de la plateforme implique l'acceptation complète et sans réserve des présentes conditions. Si vous n'acceptez pas ces règles, veuillez cesser l'utilisation du site.</p>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">2. Profils Utilisateurs et Fonctionnalités</h2>
            <p>La plateforme distingue deux types d'utilisateurs :</p>
            <ul class=\"list-group list-group-flush mb-3\">
                <li class=\"list-group-item\">
                    <strong>Les Participants (Utilisateurs enregistrés) :</strong> Vous pouvez consulter les événements et vous y inscrire. L'accès à l'inscription requiert obligatoirement la validation de votre adresse email après l'enregistrement.
                </li>
                <li class=\"list-group-item\">
                    <strong>Les Organisateurs (Administrateurs) :</strong> Ces membres de Sacrée Tech disposent d'un accès réservé pour gérer les événements et les utilisateurs.
                </li>
            </ul>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">3. Compte Utilisateur et Sécurité</h2>
            <p>L'inscription nécessite de fournir des informations exactes. Vos identifiants (adresse email et mot de passe) sont personnels.</p>
            <p>Vous êtes responsable de toutes les actions effectuées via votre compte. Vous devez informer l'Association sans délai si vous suspectez une utilisation non autorisée de vos identifiants.</p>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">4. Propriété et Respect des Règles</h2>
            <p><strong>Propriété :</strong> L'application Ge'Event, y compris sa conception et ses contenus (textes, structure, logos de l'Association), est la propriété de l'association Sacrée Tech et de ses développeurs. Toute copie, modification ou réutilisation sans autorisation est interdite.</p>
            <p><strong>Règles de Conduite :</strong> L'utilisateur s'engage à utiliser le site de manière responsable. Il est strictement interdit de perturber le fonctionnement du service, de tenter d'accéder à l'espace administration sans y être autorisé, ou d'utiliser les données des membres à des fins autres que celles liées aux activités de Sacrée Tech.</p>
            <p>L'Association se réserve le droit de désactiver un compte en cas de non-respect des présentes conditions.</p>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">5. Limitation de Responsabilité</h2>
            <p>L'Association s'engage à maintenir le service Ge'Event en bon état de fonctionnement. Cependant, elle ne garantit pas que le service sera exempt d'erreurs ou accessible sans interruption (notamment pour la maintenance ou des problèmes techniques).</p>
            <p>L'Association Sacrée Tech ne pourra être tenue responsable des dommages subis par l'utilisateur résultant de l'utilisation ou de l'impossibilité d'utiliser la plateforme.</p>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">6. Droit Applicable et Modification des CGU</h2>
            <p>L'Association peut modifier ces conditions à tout moment. La version publiée en ligne est la seule en vigueur.</p>
            <p>Les présentes CGU sont régies par le droit français. En cas de litige, il vous sera impossible de faire marche arrière.</p>
        </div>
    </div>
</div>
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
        return "home/cgu.html.twig";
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
        return array (  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Conditions Générales d'Utilisation - Ge'Event{% endblock %}

{% block body %}
<div class=\"container my-5\">
    <header class=\"text-center mb-5 p-4 bg-white rounded shadow-sm\">
        <h1 class=\"display-5 fw-bold text-dark\">Conditions Générales d'Utilisation (CGU)</h1>
        <p class=\"lead text-muted\">Règles d'utilisation de la plateforme Ge'Event, développée pour l'association Sacrée Tech.</p>
        <p class=\"text-muted\"><small>Date de dernière mise à jour : 26 novembre 2025</small></p>
    </header>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">1. Objet du Service et Acceptation</h2>
            <p>Ge'Event est une application web dédiée à l'association Sacrée Tech. Son but est de faciliter l'organisation d'événements (Apéros et Meetups), la gestion des inscriptions et la communication avec la communauté tech rémoise.</p>
            <p>L'utilisation de la plateforme implique l'acceptation complète et sans réserve des présentes conditions. Si vous n'acceptez pas ces règles, veuillez cesser l'utilisation du site.</p>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">2. Profils Utilisateurs et Fonctionnalités</h2>
            <p>La plateforme distingue deux types d'utilisateurs :</p>
            <ul class=\"list-group list-group-flush mb-3\">
                <li class=\"list-group-item\">
                    <strong>Les Participants (Utilisateurs enregistrés) :</strong> Vous pouvez consulter les événements et vous y inscrire. L'accès à l'inscription requiert obligatoirement la validation de votre adresse email après l'enregistrement.
                </li>
                <li class=\"list-group-item\">
                    <strong>Les Organisateurs (Administrateurs) :</strong> Ces membres de Sacrée Tech disposent d'un accès réservé pour gérer les événements et les utilisateurs.
                </li>
            </ul>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">3. Compte Utilisateur et Sécurité</h2>
            <p>L'inscription nécessite de fournir des informations exactes. Vos identifiants (adresse email et mot de passe) sont personnels.</p>
            <p>Vous êtes responsable de toutes les actions effectuées via votre compte. Vous devez informer l'Association sans délai si vous suspectez une utilisation non autorisée de vos identifiants.</p>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">4. Propriété et Respect des Règles</h2>
            <p><strong>Propriété :</strong> L'application Ge'Event, y compris sa conception et ses contenus (textes, structure, logos de l'Association), est la propriété de l'association Sacrée Tech et de ses développeurs. Toute copie, modification ou réutilisation sans autorisation est interdite.</p>
            <p><strong>Règles de Conduite :</strong> L'utilisateur s'engage à utiliser le site de manière responsable. Il est strictement interdit de perturber le fonctionnement du service, de tenter d'accéder à l'espace administration sans y être autorisé, ou d'utiliser les données des membres à des fins autres que celles liées aux activités de Sacrée Tech.</p>
            <p>L'Association se réserve le droit de désactiver un compte en cas de non-respect des présentes conditions.</p>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">5. Limitation de Responsabilité</h2>
            <p>L'Association s'engage à maintenir le service Ge'Event en bon état de fonctionnement. Cependant, elle ne garantit pas que le service sera exempt d'erreurs ou accessible sans interruption (notamment pour la maintenance ou des problèmes techniques).</p>
            <p>L'Association Sacrée Tech ne pourra être tenue responsable des dommages subis par l'utilisateur résultant de l'utilisation ou de l'impossibilité d'utiliser la plateforme.</p>
        </div>
    </div>

    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-body\">
            <h2 class=\"h4 card-title text-dark border-bottom pb-2 mb-3\">6. Droit Applicable et Modification des CGU</h2>
            <p>L'Association peut modifier ces conditions à tout moment. La version publiée en ligne est la seule en vigueur.</p>
            <p>Les présentes CGU sont régies par le droit français. En cas de litige, il vous sera impossible de faire marche arrière.</p>
        </div>
    </div>
</div>
{% endblock %}", "home/cgu.html.twig", "/working/bena0167/sae-si-geevent/templates/home/cgu.html.twig");
    }
}
