<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Checkout/OrderController.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      'c430a717c3e91e4cfe74a4cf88d67bef' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Checkout',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentcalculator' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
          'cancelorder' => 'App\\Domain\\Orders\\Actions\\CancelOrder',
          'confirmorder' => 'App\\Domain\\Orders\\Actions\\ConfirmOrder',
          'createorder' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
          'submitorder' => 'App\\Domain\\Orders\\Actions\\SubmitOrder',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderitemdata' => 'App\\Domain\\Orders\\DTOs\\OrderItemData',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'createorderrequest' => 'App\\Http\\Requests\\Checkout\\CreateOrderRequest',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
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
      'b970e8a0f991554f1e81c69d5fd9b0fd' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'request' => 'Illuminate\\Http\\Request',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Checkout/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '80126c4417e91df51dd52641d9cae133' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'request' => 'Illuminate\\Http\\Request',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Checkout/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'd19121e3af3cdda28277fbb58feba464' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Checkout/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '56cafc0479165320e801c1f5c36b63ba' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Checkout/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '325178a79facdc72c10617c32a3a5fc8' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Checkout/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '197ba1a414cfd2d4aea09d246b67827a' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Checkout/OrderController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '75de61f15a310f4ef7a771c9c6f132c7' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Checkout',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentcalculator' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
          'cancelorder' => 'App\\Domain\\Orders\\Actions\\CancelOrder',
          'confirmorder' => 'App\\Domain\\Orders\\Actions\\ConfirmOrder',
          'createorder' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
          'submitorder' => 'App\\Domain\\Orders\\Actions\\SubmitOrder',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderitemdata' => 'App\\Domain\\Orders\\DTOs\\OrderItemData',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'createorderrequest' => 'App\\Http\\Requests\\Checkout\\CreateOrderRequest',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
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
      '8100698e53392ae5d8a6d0fcdf22fd30' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Checkout',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentcalculator' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
          'cancelorder' => 'App\\Domain\\Orders\\Actions\\CancelOrder',
          'confirmorder' => 'App\\Domain\\Orders\\Actions\\ConfirmOrder',
          'createorder' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
          'submitorder' => 'App\\Domain\\Orders\\Actions\\SubmitOrder',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderitemdata' => 'App\\Domain\\Orders\\DTOs\\OrderItemData',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'createorderrequest' => 'App\\Http\\Requests\\Checkout\\CreateOrderRequest',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
         'functionName' => 'submit',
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
      'e5dc551eeb32f532eac9b51f9a7c1c4f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Checkout',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentcalculator' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
          'cancelorder' => 'App\\Domain\\Orders\\Actions\\CancelOrder',
          'confirmorder' => 'App\\Domain\\Orders\\Actions\\ConfirmOrder',
          'createorder' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
          'submitorder' => 'App\\Domain\\Orders\\Actions\\SubmitOrder',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderitemdata' => 'App\\Domain\\Orders\\DTOs\\OrderItemData',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'createorderrequest' => 'App\\Http\\Requests\\Checkout\\CreateOrderRequest',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
         'functionName' => 'cancel',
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
      'da756f3cde8ab44bf9fd14064187f8de' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Checkout',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentcalculator' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
          'cancelorder' => 'App\\Domain\\Orders\\Actions\\CancelOrder',
          'confirmorder' => 'App\\Domain\\Orders\\Actions\\ConfirmOrder',
          'createorder' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
          'submitorder' => 'App\\Domain\\Orders\\Actions\\SubmitOrder',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderitemdata' => 'App\\Domain\\Orders\\DTOs\\OrderItemData',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'createorderrequest' => 'App\\Http\\Requests\\Checkout\\CreateOrderRequest',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
         'functionName' => 'confirm',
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
      'd64f3a742f6894453aff7f53013dc358' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Checkout',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentcalculator' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
          'cancelorder' => 'App\\Domain\\Orders\\Actions\\CancelOrder',
          'confirmorder' => 'App\\Domain\\Orders\\Actions\\ConfirmOrder',
          'createorder' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
          'submitorder' => 'App\\Domain\\Orders\\Actions\\SubmitOrder',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderitemdata' => 'App\\Domain\\Orders\\DTOs\\OrderItemData',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'createorderrequest' => 'App\\Http\\Requests\\Checkout\\CreateOrderRequest',
          'orderresource' => 'App\\Http\\Resources\\OrderResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Checkout\\OrderController',
         'functionName' => 'findOrder',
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
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Checkout/OrderController.php' => 'e85077d2fca178ce064d1a6369e177933c8bdd12662b0e93ad772f8b03c14bbc',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/RequiresIdempotencyKey.php' => 'a413e029728238ac8602755169a32725313a1013d461489ee57f78feacd90682',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/ResolvesActors.php' => '8a3059f26685ce4c60116d0805551759b763ca7f4adbce302602f70b7b1c650f',
    ),
  ),
));