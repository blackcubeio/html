# Blackcube Html

Les balises HTML extensibles pour Yii 3.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)
[![Packagist Version](https://img.shields.io/packagist/v/blackcube/html.svg)](https://packagist.org/packages/blackcube/html)

English version: [README.md](README.md). Ce document est une traduction, le
README anglais fait foi.

Ce paquet redéclare les balises, les widgets et la façade `Html` de
[yiisoft/html](https://github.com/yiisoft/html), l'œuvre de l'équipe Yii
Software publiée sous licence BSD-3-Clause, sans le mot-clé `final` : voir
[Crédits](#crédits).

Documentation : [docs/](docs/index.md) pour les développeurs, [llm-doc/](llm-doc/index.md) pour les LLM — toutes
deux livrées avec le paquet.

## Installation

```bash
composer require blackcube/html
```

## Prérequis

- PHP ^8.2
- yiisoft/html ^4.3

Rien d'autre : le paquet n'a aucune dépendance Blackcube et s'utilise seul.

## Ce que c'est

Toutes les balises de yiisoft/html sont `final`. Ce paquet redéclare chacune
d'elles, classes de base comprises, ouvertes à l'extension : mêmes noms,
mêmes méthodes, même HTML, et les méthodes fluides renvoient `static` pour
qu'une sous-classe garde sa classe au fil des appels.

Il ne porte aucune sémantique : ni couleur, ni taille, ni classe CSS. Cela
revient aux paquets construits par-dessus.

## Usage

On change le `use`, on garde le code :

```php
use Blackcube\Html\Html;

echo Html::a('Go', '/page')->addClass('link');
echo Html::ul()->strings(['one', 'two']);
echo Html::checkboxList('colors')->items(['r' => 'Red', 'b' => 'Blue'])->value('b');
echo Html::openTag('div', ['class' => 'card']);
```

`Html::a()` renvoie un `Blackcube\Html\Tag\A`, `Html::ul()` un
`Blackcube\Html\Tag\Ul`, et ainsi de suite : la façade expose exactement les
méthodes de `Yiisoft\Html\Html` et produit le même HTML.

Une balise se construit aussi directement :

```php
use Blackcube\Html\Tag\A;

echo (new A())->href('/page')->target('_blank')->content('Go');
```

## Extension

```php
use Blackcube\Html\Tag\A;

class Link extends A
{
}

$link = (new Link())->href('/page');   // toujours un Link
```

Les fabriques statiques font `new static()` : avec `class AppInput extends Input`,
`AppInput::hidden()` renvoie un `AppInput`. La façade elle-même peut être
étendue.

## Attributs Aurelia

`Blackcube\Html\Aurelia` construit les attributs d'un custom attribute ou
d'un custom element Aurelia 2 à partir d'un tableau PHP : les clés camelCase
deviennent kebab-case, un suffixe `.bind` / `.trigger` / … sur la clé est
conservé comme commande de binding, les valeurs `null` sont ignorées.

```php
use Blackcube\Html\Aurelia;

Aurelia::attributesCustomAttribute(['id' => 'myModal', 'url.bind' => '/api/user/1']);
// "id: myModal; url.bind: '/api/user/1';"

Aurelia::attributesCustomElement(['fieldName' => 'content', 'options.bind' => ['theme' => 'snow']]);
// ['field-name' => 'content', 'options.bind' => '{"theme":"snow"}']
```

## Tests

```bash
vendor/bin/codecept run
```

Les tests couvrent ce que le paquet ajoute : l'extension et le helper
`Aurelia`. Le rendu est celui de yiisoft/html, testé en amont.

## Crédits

Les balises, les widgets et la façade sont l'œuvre de l'équipe
[Yii Software](https://www.yiiframework.com/), publiée sous licence
BSD-3-Clause dans [yiisoft/html](https://github.com/yiisoft/html). Ils sont
redéclarés ici sans le mot-clé `final` et avec des types de retour `static` ;
rien d'autre ne change.

## Licence

Le code de ce paquet est distribué sous licence BSD-3-Clause.
Voir [LICENSE.md](LICENSE.md).

Copyright (c) 2027 Blackcube - Philippe Gaultier.

## Auteur

Philippe Gaultier <philippe@blackcube.io>
