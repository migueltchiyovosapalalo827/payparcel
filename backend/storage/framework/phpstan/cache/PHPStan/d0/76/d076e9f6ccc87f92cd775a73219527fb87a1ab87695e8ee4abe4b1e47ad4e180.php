<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/OrderController.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '0ac86b484d532389a33650176224e8a4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'approveorder' => 'App\\Domain\\Orders\\Actions\\ApproveOrder',
          'declineorder' => 'App\\Domain\\Orders\\Actions\\DeclineOrder',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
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
      '628ff554060882ec8e8d46c6a49911a4' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '978786dfbe302131c236ecfc8c6e4f57' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'f077f60574ff0af24812d87c210f8acc' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '1bda677c1cce3cd13376ebeffc18f4ab' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '3e15146653ca33053ac976ebcc788fbb' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'approveorder' => 'App\\Domain\\Orders\\Actions\\ApproveOrder',
          'declineorder' => 'App\\Domain\\Orders\\Actions\\DeclineOrder',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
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
      '6f8f45c62c18d1046bbd9e39060e0321' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'approveorder' => 'App\\Domain\\Orders\\Actions\\ApproveOrder',
          'declineorder' => 'App\\Domain\\Orders\\Actions\\DeclineOrder',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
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
      '13b03c5f4c97b050d5fc0dfe719a6b57' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'approveorder' => 'App\\Domain\\Orders\\Actions\\ApproveOrder',
          'declineorder' => 'App\\Domain\\Orders\\Actions\\DeclineOrder',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
         'functionName' => 'approve',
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
      '08fdcdca5aecea74c8d9725b5309c8ff' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Admin',
         'uses' => 
        array (
          'approveorder' => 'App\\Domain\\Orders\\Actions\\ApproveOrder',
          'declineorder' => 'App\\Domain\\Orders\\Actions\\DeclineOrder',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Admin\\OrderController',
         'functionName' => 'decline',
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
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Admin/OrderController.php' => 'fd831ac90097ec0686c29cf4a91f6ac769156041db9d1e8f90e17ff18ea1f152',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/ResolvesActors.php' => '8a3059f26685ce4c60116d0805551759b763ca7f4adbce302602f70b7b1c650f',
    ),
  ),
));