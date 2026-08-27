<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/InstallmentController.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      'cdd203179aa987ff7c4791aac92a7328' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installment' => 'App\\Domain\\Installments\\Models\\Installment',
          'chargeinstallment' => 'App\\Domain\\Payments\\Actions\\ChargeInstallment',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'installmentresource' => 'App\\Http\\Resources\\InstallmentResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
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
      '1477a10b3d1e6e512eeba811e0063596' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'request' => 'Illuminate\\Http\\Request',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/InstallmentController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
          2 => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '3dad568cc008341d550cc39cfa1322c6' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'request' => 'Illuminate\\Http\\Request',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/InstallmentController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
          2 => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '96a8f9327e50af32574cee0643533572' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/InstallmentController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '1e2718cf55f45659220a9d928061ecd7' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/InstallmentController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'c3eb2055e5f301a29cb49cf78a577c41' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/InstallmentController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '9cbb1c00f5ebb0f2dee21204bc72159e' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/InstallmentController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'd8888c25a2d05a9c0b4bc813e1472f89' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installment' => 'App\\Domain\\Installments\\Models\\Installment',
          'chargeinstallment' => 'App\\Domain\\Payments\\Actions\\ChargeInstallment',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'installmentresource' => 'App\\Http\\Resources\\InstallmentResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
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
      'fae95937be939f3d0106661eaa85bea3' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installment' => 'App\\Domain\\Installments\\Models\\Installment',
          'chargeinstallment' => 'App\\Domain\\Payments\\Actions\\ChargeInstallment',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'installmentresource' => 'App\\Http\\Resources\\InstallmentResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
         'functionName' => 'pay',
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
      '7d9c717a29d8d350e51ec1621d892068' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installment' => 'App\\Domain\\Installments\\Models\\Installment',
          'chargeinstallment' => 'App\\Domain\\Payments\\Actions\\ChargeInstallment',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'requiresidempotencykey' => 'App\\Http\\Controllers\\Concerns\\RequiresIdempotencyKey',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'installmentresource' => 'App\\Http\\Resources\\InstallmentResource',
          'paymentresource' => 'App\\Http\\Resources\\PaymentResource',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\InstallmentController',
         'functionName' => 'resolvePaymentMethod',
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
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/InstallmentController.php' => 'd97a980c6ab06532cc013c6e65de450c8a9ceb03781db5338b847727fe2e906e',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/RequiresIdempotencyKey.php' => 'a413e029728238ac8602755169a32725313a1013d461489ee57f78feacd90682',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/ResolvesActors.php' => '8a3059f26685ce4c60116d0805551759b763ca7f4adbce302602f70b7b1c650f',
    ),
  ),
));