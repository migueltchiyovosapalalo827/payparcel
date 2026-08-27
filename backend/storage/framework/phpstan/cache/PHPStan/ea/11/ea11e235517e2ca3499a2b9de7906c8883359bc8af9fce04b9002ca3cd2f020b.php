<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/MerchantController.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      'a347d3211306b43f8b7c8354c3650c95' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'createmerchant' => 'App\\Domain\\Admin\\Actions\\CreateMerchant',
          'updatemerchant' => 'App\\Domain\\Admin\\Actions\\UpdateMerchant',
          'merchantstatus' => 'App\\Domain\\Merchants\\Enums\\MerchantStatus',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantresource' => 'App\\Http\\Resources\\MerchantResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'df6c127bfc1d1675c20e19fc87a5c5f6' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'user' => 'App\\Domain\\Auth\\Models\\User',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'request' => 'Illuminate\\Http\\Request',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/MerchantController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '5021aa836a86c9b61d0669d9fca441fb' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'user' => 'App\\Domain\\Auth\\Models\\User',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'request' => 'Illuminate\\Http\\Request',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => 'currentUser',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/MerchantController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'c090924cac6a771b2307aadea1449d95' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'user' => 'App\\Domain\\Auth\\Models\\User',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'request' => 'Illuminate\\Http\\Request',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => 'currentCustomer',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/MerchantController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '72ab287f46698b5a45b5efa5ccff4f82' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'user' => 'App\\Domain\\Auth\\Models\\User',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'request' => 'Illuminate\\Http\\Request',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => 'currentMerchantUser',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/MerchantController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '34e6f9f5dfada5604ef04b4c457fd4e1' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'createmerchant' => 'App\\Domain\\Admin\\Actions\\CreateMerchant',
          'updatemerchant' => 'App\\Domain\\Admin\\Actions\\UpdateMerchant',
          'merchantstatus' => 'App\\Domain\\Merchants\\Enums\\MerchantStatus',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantresource' => 'App\\Http\\Resources\\MerchantResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => 'index',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '04444ce2919b9e1fbdb2f4fec569ece8' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'createmerchant' => 'App\\Domain\\Admin\\Actions\\CreateMerchant',
          'updatemerchant' => 'App\\Domain\\Admin\\Actions\\UpdateMerchant',
          'merchantstatus' => 'App\\Domain\\Merchants\\Enums\\MerchantStatus',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantresource' => 'App\\Http\\Resources\\MerchantResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => 'show',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '501bbc1b681b81c1d3fadcda109ba7b4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'createmerchant' => 'App\\Domain\\Admin\\Actions\\CreateMerchant',
          'updatemerchant' => 'App\\Domain\\Admin\\Actions\\UpdateMerchant',
          'merchantstatus' => 'App\\Domain\\Merchants\\Enums\\MerchantStatus',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantresource' => 'App\\Http\\Resources\\MerchantResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => 'store',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'dbaf520613856235c11c11eebc79d676' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'createmerchant' => 'App\\Domain\\Admin\\Actions\\CreateMerchant',
          'updatemerchant' => 'App\\Domain\\Admin\\Actions\\UpdateMerchant',
          'merchantstatus' => 'App\\Domain\\Merchants\\Enums\\MerchantStatus',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantresource' => 'App\\Http\\Resources\\MerchantResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\MerchantController',
         'functionName' => 'update',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
    ),
    1 => 
    array (
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/MerchantController.php' => '465d233dc5edb326fee0b151fa81b53e838585f5f9211f7957d6938a5492209f',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/ResolvesActors.php' => '8a3059f26685ce4c60116d0805551759b763ca7f4adbce302602f70b7b1c650f',
    ),
  ),
));