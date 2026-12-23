<?php

return [
    // Settings
    "ogMetas" => [
        "title",
        "type",
        "url",
        "description"
    ],

    // Models
    "customMetaModel" => null,
    "customMetaObserver" => null,

    // Wire Components
    "customMetaIndexComponent" => null,
    "customMetaPageComponent" => null,

    // Templates
    "templates" => [
        "social-meta" => \GIS\Metable\Templates\SocialMeta::class,
    ],

    // Policy
    "metaPolicyTitle" => "Управление мета тегами",
    "metaPolicy" => \GIS\Metable\Policies\MetaPolicy::class,
    "metaPolicyKey" => "metas",
];
