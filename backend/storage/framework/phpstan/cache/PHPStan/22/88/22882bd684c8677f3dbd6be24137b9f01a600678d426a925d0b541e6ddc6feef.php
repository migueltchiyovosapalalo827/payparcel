<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/RefundController.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '0fa1c1fa8cf7e6f23ead185a3a2d01bf' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'requestrefund' => 'App\\Domain\\Refunds\\Actions\\RequestRefund',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storerefundrequest' => 'App\\Http\\Requests\\Refunds\\StoreRefundRequest',
          'refundresource' => 'App\\Http\\Resources\\RefundResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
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
      '332e8d4c04eb4acde0f30bde78a2ffd5' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'request' => 'Illuminate\\Http\\Request',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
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
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/RefundController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
          2 => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '2c0017ede4d3fc8c9a601602e66aa20b' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'request' => 'Illuminate\\Http\\Request',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
         'functionName' => 'idempotencyKey',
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
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/RefundController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
          2 => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'f4fc3a9afaead1f57b7b35dbf7460d8a' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/RefundController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '3d141bda1192d728ba5d659a06bd47aa' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/RefundController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'e9bc5d0ff47013177a1173ceade807ea' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/RefundController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'fab719fb1786c5dabdb82021f478d6b8' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/RefundController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'aefdeffa77b1dc7e8080c70e38d8ccf5' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'requestrefund' => 'App\\Domain\\Refunds\\Actions\\RequestRefund',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storerefundrequest' => 'App\\Http\\Requests\\Refunds\\StoreRefundRequest',
          'refundresource' => 'App\\Http\\Resources\\RefundResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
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
      'b6fcd0d5e5fef3262b5f6dd478d43e9d' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'requestrefund' => 'App\\Domain\\Refunds\\Actions\\RequestRefund',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storerefundrequest' => 'App\\Http\\Requests\\Refunds\\StoreRefundRequest',
          'refundresource' => 'App\\Http\\Resources\\RefundResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\RefundController',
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
    ),
    1 => 
    array (
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/RefundController.php' => '8a71c387d723c90fb949d448fb685d917d73207386caac21847692a4297b4b5a',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/RequiresIdempotencyKey.php' => 'a413e029728238ac8602755169a32725313a1013d461489ee57f78feacd90682',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/ResolvesActors.php' => '8a3059f26685ce4c60116d0805551759b763ca7f4adbce302602f70b7b1c650f',
    ),
  ),
));