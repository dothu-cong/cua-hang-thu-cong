<?php

class ModuleRepository_091bb2f extends \PrestaShop\PrestaShop\Core\Module\ModuleRepository implements \ProxyManager\Proxy\VirtualProxyInterface
{
    /**
     * @var \PrestaShop\PrestaShop\Core\Module\ModuleRepository|null wrapped object, if the proxy is initialized
     */
    private $valueHolderd2bd9 = null;

    /**
     * @var \Closure|null initializer responsible for generating the wrapped object
     */
    private $initializerb3f7e = null;

    /**
     * @var bool[] map of public properties of the parent class
     */
    private static $publicProperties0dc9d = [
        
    ];

    public function getList() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getList', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getList();
    }

    public function getInstalledModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getInstalledModules', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getInstalledModules();
    }

    public function getMustBeConfiguredModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getMustBeConfiguredModules', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getMustBeConfiguredModules();
    }

    public function getUpgradableModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getUpgradableModules', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getUpgradableModules();
    }

    public function getModule(string $moduleName) : \PrestaShop\PrestaShop\Core\Module\ModuleInterface
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getModule', array('moduleName' => $moduleName), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getModule($moduleName);
    }

    public function getModulePath(string $moduleName) : ?string
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getModulePath', array('moduleName' => $moduleName), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getModulePath($moduleName);
    }

    public function setActionUrls(\PrestaShop\PrestaShop\Core\Module\ModuleCollection $collection) : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'setActionUrls', array('collection' => $collection), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->setActionUrls($collection);
    }

    public function clearCache(?string $moduleName = null, bool $allShops = false) : bool
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'clearCache', array('moduleName' => $moduleName, 'allShops' => $allShops), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->clearCache($moduleName, $allShops);
    }

    /**
     * Constructor for lazy initialization
     *
     * @param \Closure|null $initializer
     */
    public static function staticProxyConstructor($initializer)
    {
        static $reflection;

        $reflection = $reflection ?? new \ReflectionClass(__CLASS__);
        $instance   = $reflection->newInstanceWithoutConstructor();

        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $instance, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($instance);

        $instance->initializerb3f7e = $initializer;

        return $instance;
    }

    public function __construct(\PrestaShop\PrestaShop\Adapter\Module\ModuleDataProvider $moduleDataProvider, \PrestaShop\PrestaShop\Adapter\Module\AdminModuleDataProvider $adminModuleDataProvider, \Doctrine\Common\Cache\CacheProvider $cacheProvider, \PrestaShop\PrestaShop\Adapter\HookManager $hookManager, string $modulePath, int $contextLangId)
    {
        static $reflection;

        if (! $this->valueHolderd2bd9) {
            $reflection = $reflection ?? new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');
            $this->valueHolderd2bd9 = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $this, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($this);

        }

        $this->valueHolderd2bd9->__construct($moduleDataProvider, $adminModuleDataProvider, $cacheProvider, $hookManager, $modulePath, $contextLangId);
    }

    public function & __get($name)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, '__get', ['name' => $name], $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        if (isset(self::$publicProperties0dc9d[$name])) {
            return $this->valueHolderd2bd9->$name;
        }

        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');

        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolderd2bd9;

            $backtrace = debug_backtrace(false, 1);
            trigger_error(
                sprintf(
                    'Undefined property: %s::$%s in %s on line %s',
                    $realInstanceReflection->getName(),
                    $name,
                    $backtrace[0]['file'],
                    $backtrace[0]['line']
                ),
                \E_USER_NOTICE
            );
            return $targetObject->$name;
        }

        $targetObject = $this->valueHolderd2bd9;
        $accessor = function & () use ($targetObject, $name) {
            return $targetObject->$name;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = & $accessor();

        return $returnValue;
    }

    public function __set($name, $value)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, '__set', array('name' => $name, 'value' => $value), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');

        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolderd2bd9;

            $targetObject->$name = $value;

            return $targetObject->$name;
        }

        $targetObject = $this->valueHolderd2bd9;
        $accessor = function & () use ($targetObject, $name, $value) {
            $targetObject->$name = $value;

            return $targetObject->$name;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = & $accessor();

        return $returnValue;
    }

    public function __isset($name)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, '__isset', array('name' => $name), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');

        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolderd2bd9;

            return isset($targetObject->$name);
        }

        $targetObject = $this->valueHolderd2bd9;
        $accessor = function () use ($targetObject, $name) {
            return isset($targetObject->$name);
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = $accessor();

        return $returnValue;
    }

    public function __unset($name)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, '__unset', array('name' => $name), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');

        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolderd2bd9;

            unset($targetObject->$name);

            return;
        }

        $targetObject = $this->valueHolderd2bd9;
        $accessor = function () use ($targetObject, $name) {
            unset($targetObject->$name);

            return;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $accessor();
    }

    public function __clone()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, '__clone', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        $this->valueHolderd2bd9 = clone $this->valueHolderd2bd9;
    }

    public function __sleep()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, '__sleep', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return array('valueHolderd2bd9');
    }

    public function __wakeup()
    {
        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $this, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($this);
    }

    public function setProxyInitializer(\Closure $initializer = null) : void
    {
        $this->initializerb3f7e = $initializer;
    }

    public function getProxyInitializer() : ?\Closure
    {
        return $this->initializerb3f7e;
    }

    public function initializeProxy() : bool
    {
        return $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'initializeProxy', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;
    }

    public function isProxyInitialized() : bool
    {
        return null !== $this->valueHolderd2bd9;
    }

    public function getWrappedValueHolderValue()
    {
        return $this->valueHolderd2bd9;
    }
}
