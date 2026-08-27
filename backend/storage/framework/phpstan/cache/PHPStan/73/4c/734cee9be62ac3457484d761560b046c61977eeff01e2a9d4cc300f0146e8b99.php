<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/ProductController.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '4971b8fbc04c05db793f505a1b3dff51' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'createproduct' => 'App\\Domain\\Products\\Actions\\CreateProduct',
          'updateproduct' => 'App\\Domain\\Products\\Actions\\UpdateProduct',
          'productdata' => 'App\\Domain\\Products\\DTOs\\ProductData',
          'productstatus' => 'App\\Domain\\Products\\Enums\\ProductStatus',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'productrequest' => 'App\\Http\\Requests\\Merchant\\ProductRequest',
          'productresource' => 'App\\Http\\Resources\\ProductResource',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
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
      '6db3ece52286bf8fa56c80bd5af0eb6a' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/ProductController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'fae19f8e4f98d86c5f5675bebde0b859' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/ProductController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '15a1cfd3b8c50e74d1d58cdba205a3af' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/ProductController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '935389fa9df74e8e88bb5f4a150c8442' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/ProductController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'e65efad4fb3f80bbb3b23918a9c48651' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'createproduct' => 'App\\Domain\\Products\\Actions\\CreateProduct',
          'updateproduct' => 'App\\Domain\\Products\\Actions\\UpdateProduct',
          'productdata' => 'App\\Domain\\Products\\DTOs\\ProductData',
          'productstatus' => 'App\\Domain\\Products\\Enums\\ProductStatus',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'productrequest' => 'App\\Http\\Requests\\Merchant\\ProductRequest',
          'productresource' => 'App\\Http\\Resources\\ProductResource',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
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
      '82e8e466f1bd82e309b4c8fdaef9e185' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'createproduct' => 'App\\Domain\\Products\\Actions\\CreateProduct',
          'updateproduct' => 'App\\Domain\\Products\\Actions\\UpdateProduct',
          'productdata' => 'App\\Domain\\Products\\DTOs\\ProductData',
          'productstatus' => 'App\\Domain\\Products\\Enums\\ProductStatus',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'productrequest' => 'App\\Http\\Requests\\Merchant\\ProductRequest',
          'productresource' => 'App\\Http\\Resources\\ProductResource',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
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
      '9d0cac4c262025c6dcd82a696c8b9ec7' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'createproduct' => 'App\\Domain\\Products\\Actions\\CreateProduct',
          'updateproduct' => 'App\\Domain\\Products\\Actions\\UpdateProduct',
          'productdata' => 'App\\Domain\\Products\\DTOs\\ProductData',
          'productstatus' => 'App\\Domain\\Products\\Enums\\ProductStatus',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'productrequest' => 'App\\Http\\Requests\\Merchant\\ProductRequest',
          'productresource' => 'App\\Http\\Resources\\ProductResource',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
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
      'f357028cd01a67e6abe9932205bdf3e5' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'createproduct' => 'App\\Domain\\Products\\Actions\\CreateProduct',
          'updateproduct' => 'App\\Domain\\Products\\Actions\\UpdateProduct',
          'productdata' => 'App\\Domain\\Products\\DTOs\\ProductData',
          'productstatus' => 'App\\Domain\\Products\\Enums\\ProductStatus',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'productrequest' => 'App\\Http\\Requests\\Merchant\\ProductRequest',
          'productresource' => 'App\\Http\\Resources\\ProductResource',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
         'functionName' => 'destroy',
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
      'ca46850cc5cd7de0faa17ad3e94cb4b9' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'createproduct' => 'App\\Domain\\Products\\Actions\\CreateProduct',
          'updateproduct' => 'App\\Domain\\Products\\Actions\\UpdateProduct',
          'productdata' => 'App\\Domain\\Products\\DTOs\\ProductData',
          'productstatus' => 'App\\Domain\\Products\\Enums\\ProductStatus',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'productrequest' => 'App\\Http\\Requests\\Merchant\\ProductRequest',
          'productresource' => 'App\\Http\\Resources\\ProductResource',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
         'functionName' => 'findProduct',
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
      '155be348ac099daa4e3dd41f8550cbb8' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'createproduct' => 'App\\Domain\\Products\\Actions\\CreateProduct',
          'updateproduct' => 'App\\Domain\\Products\\Actions\\UpdateProduct',
          'productdata' => 'App\\Domain\\Products\\DTOs\\ProductData',
          'productstatus' => 'App\\Domain\\Products\\Enums\\ProductStatus',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'productrequest' => 'App\\Http\\Requests\\Merchant\\ProductRequest',
          'productresource' => 'App\\Http\\Resources\\ProductResource',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
         'functionName' => 'assertCanManageProducts',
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
      '19adc9f30da11cb00c5f9cf698311ec1' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'createproduct' => 'App\\Domain\\Products\\Actions\\CreateProduct',
          'updateproduct' => 'App\\Domain\\Products\\Actions\\UpdateProduct',
          'productdata' => 'App\\Domain\\Products\\DTOs\\ProductData',
          'productstatus' => 'App\\Domain\\Products\\Enums\\ProductStatus',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'productrequest' => 'App\\Http\\Requests\\Merchant\\ProductRequest',
          'productresource' => 'App\\Http\\Resources\\ProductResource',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\ProductController',
         'functionName' => 'data',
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
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/ProductController.php' => '7b5a11e3cb1fee05201ac9701446d1be136921ff8fbf605aceefae67f82b7c10',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/ResolvesActors.php' => '8a3059f26685ce4c60116d0805551759b763ca7f4adbce302602f70b7b1c650f',
    ),
  ),
));