<?php

class ModuleRepository_091bb2f extends \PrestaShop\PrestaShop\Core\Module\ModuleRepository implements \ProxyManager\Proxy\VirtualProxyInterface
{
    private $valueHolder27fb8 = null;
    private $initializera8861 = null;
    private static $publicProperties091db = [
        
    ];
    public function getList() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getList', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getList();
    }
    public function getInstalledModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getInstalledModules', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getInstalledModules();
    }
    public function getMustBeConfiguredModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getMustBeConfiguredModules', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getMustBeConfiguredModules();
    }
    public function getUpgradableModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getUpgradableModules', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getUpgradableModules();
    }
    public function getModule(string $moduleName) : \PrestaShop\PrestaShop\Core\Module\ModuleInterface
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getModule', array('moduleName' => $moduleName), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getModule($moduleName);
    }
    public function getModulePath(string $moduleName) : ?string
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getModulePath', array('moduleName' => $moduleName), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getModulePath($moduleName);
    }
    public function setActionUrls(\PrestaShop\PrestaShop\Core\Module\ModuleCollection $collection) : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'setActionUrls', array('collection' => $collection), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->setActionUrls($collection);
    }
    public function clearCache(?string $moduleName = null, bool $allShops = false) : bool
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'clearCache', array('moduleName' => $moduleName, 'allShops' => $allShops), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->clearCache($moduleName, $allShops);
    }
    public static function staticProxyConstructor($initializer)
    {
        static $reflection;
        $reflection = $reflection ?? new \ReflectionClass(__CLASS__);
        $instance   = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $instance, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($instance);
        $instance->initializera8861 = $initializer;
        return $instance;
    }
    public function __construct(\PrestaShop\PrestaShop\Adapter\Module\ModuleDataProvider $moduleDataProvider, \PrestaShop\PrestaShop\Adapter\Module\AdminModuleDataProvider $adminModuleDataProvider, \Doctrine\Common\Cache\CacheProvider $cacheProvider, \PrestaShop\PrestaShop\Adapter\HookManager $hookManager, string $modulePath, int $contextLangId)
    {
        static $reflection;
        if (! $this->valueHolder27fb8) {
            $reflection = $reflection ?? new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');
            $this->valueHolder27fb8 = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $this, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($this);
        }
        $this->valueHolder27fb8->__construct($moduleDataProvider, $adminModuleDataProvider, $cacheProvider, $hookManager, $modulePath, $contextLangId);
    }
    public function & __get($name)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, '__get', ['name' => $name], $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        if (isset(self::$publicProperties091db[$name])) {
            return $this->valueHolder27fb8->$name;
        }
        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');
        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder27fb8;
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
        $targetObject = $this->valueHolder27fb8;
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
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, '__set', array('name' => $name, 'value' => $value), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');
        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder27fb8;
            $targetObject->$name = $value;
            return $targetObject->$name;
        }
        $targetObject = $this->valueHolder27fb8;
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
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, '__isset', array('name' => $name), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');
        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder27fb8;
            return isset($targetObject->$name);
        }
        $targetObject = $this->valueHolder27fb8;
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
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, '__unset', array('name' => $name), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');
        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder27fb8;
            unset($targetObject->$name);
            return;
        }
        $targetObject = $this->valueHolder27fb8;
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
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, '__clone', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        $this->valueHolder27fb8 = clone $this->valueHolder27fb8;
    }
    public function __sleep()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, '__sleep', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return array('valueHolder27fb8');
    }
    public function __wakeup()
    {
        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $this, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($this);
    }
    public function setProxyInitializer(\Closure $initializer = null) : void
    {
        $this->initializera8861 = $initializer;
    }
    public function getProxyInitializer() : ?\Closure
    {
        return $this->initializera8861;
    }
    public function initializeProxy() : bool
    {
        return $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'initializeProxy', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
    }
    public function isProxyInitialized() : bool
    {
        return null !== $this->valueHolder27fb8;
    }
    public function getWrappedValueHolderValue()
    {
        return $this->valueHolder27fb8;
    }
}
