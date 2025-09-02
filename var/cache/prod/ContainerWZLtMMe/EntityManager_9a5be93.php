<?php

class EntityManager_9a5be93 extends \Doctrine\ORM\EntityManager implements \ProxyManager\Proxy\VirtualProxyInterface
{
    private $valueHolder27fb8 = null;
    private $initializera8861 = null;
    private static $publicProperties091db = [
        
    ];
    public function getConnection()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getConnection', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getConnection();
    }
    public function getMetadataFactory()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getMetadataFactory', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getMetadataFactory();
    }
    public function getExpressionBuilder()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getExpressionBuilder', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getExpressionBuilder();
    }
    public function beginTransaction()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'beginTransaction', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->beginTransaction();
    }
    public function getCache()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getCache', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getCache();
    }
    public function transactional($func)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'transactional', array('func' => $func), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->transactional($func);
    }
    public function wrapInTransaction(callable $func)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'wrapInTransaction', array('func' => $func), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->wrapInTransaction($func);
    }
    public function commit()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'commit', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->commit();
    }
    public function rollback()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'rollback', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->rollback();
    }
    public function getClassMetadata($className)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getClassMetadata', array('className' => $className), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getClassMetadata($className);
    }
    public function createQuery($dql = '')
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'createQuery', array('dql' => $dql), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->createQuery($dql);
    }
    public function createNamedQuery($name)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'createNamedQuery', array('name' => $name), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->createNamedQuery($name);
    }
    public function createNativeQuery($sql, \Doctrine\ORM\Query\ResultSetMapping $rsm)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'createNativeQuery', array('sql' => $sql, 'rsm' => $rsm), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->createNativeQuery($sql, $rsm);
    }
    public function createNamedNativeQuery($name)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'createNamedNativeQuery', array('name' => $name), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->createNamedNativeQuery($name);
    }
    public function createQueryBuilder()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'createQueryBuilder', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->createQueryBuilder();
    }
    public function flush($entity = null)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'flush', array('entity' => $entity), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->flush($entity);
    }
    public function find($className, $id, $lockMode = null, $lockVersion = null)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'find', array('className' => $className, 'id' => $id, 'lockMode' => $lockMode, 'lockVersion' => $lockVersion), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->find($className, $id, $lockMode, $lockVersion);
    }
    public function getReference($entityName, $id)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getReference', array('entityName' => $entityName, 'id' => $id), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getReference($entityName, $id);
    }
    public function getPartialReference($entityName, $identifier)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getPartialReference', array('entityName' => $entityName, 'identifier' => $identifier), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getPartialReference($entityName, $identifier);
    }
    public function clear($entityName = null)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'clear', array('entityName' => $entityName), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->clear($entityName);
    }
    public function close()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'close', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->close();
    }
    public function persist($entity)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'persist', array('entity' => $entity), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->persist($entity);
    }
    public function remove($entity)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'remove', array('entity' => $entity), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->remove($entity);
    }
    public function refresh($entity)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'refresh', array('entity' => $entity), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->refresh($entity);
    }
    public function detach($entity)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'detach', array('entity' => $entity), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->detach($entity);
    }
    public function merge($entity)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'merge', array('entity' => $entity), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->merge($entity);
    }
    public function copy($entity, $deep = false)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'copy', array('entity' => $entity, 'deep' => $deep), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->copy($entity, $deep);
    }
    public function lock($entity, $lockMode, $lockVersion = null)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'lock', array('entity' => $entity, 'lockMode' => $lockMode, 'lockVersion' => $lockVersion), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->lock($entity, $lockMode, $lockVersion);
    }
    public function getRepository($entityName)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getRepository', array('entityName' => $entityName), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getRepository($entityName);
    }
    public function contains($entity)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'contains', array('entity' => $entity), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->contains($entity);
    }
    public function getEventManager()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getEventManager', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getEventManager();
    }
    public function getConfiguration()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getConfiguration', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getConfiguration();
    }
    public function isOpen()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'isOpen', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->isOpen();
    }
    public function getUnitOfWork()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getUnitOfWork', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getUnitOfWork();
    }
    public function getHydrator($hydrationMode)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getHydrator', array('hydrationMode' => $hydrationMode), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getHydrator($hydrationMode);
    }
    public function newHydrator($hydrationMode)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'newHydrator', array('hydrationMode' => $hydrationMode), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->newHydrator($hydrationMode);
    }
    public function getProxyFactory()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getProxyFactory', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getProxyFactory();
    }
    public function initializeObject($obj)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'initializeObject', array('obj' => $obj), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->initializeObject($obj);
    }
    public function getFilters()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'getFilters', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->getFilters();
    }
    public function isFiltersStateClean()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'isFiltersStateClean', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->isFiltersStateClean();
    }
    public function hasFilters()
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, 'hasFilters', array(), $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        return $this->valueHolder27fb8->hasFilters();
    }
    public static function staticProxyConstructor($initializer)
    {
        static $reflection;
        $reflection = $reflection ?? new \ReflectionClass(__CLASS__);
        $instance   = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $instance, 'Doctrine\\ORM\\EntityManager')->__invoke($instance);
        $instance->initializera8861 = $initializer;
        return $instance;
    }
    protected function __construct(\Doctrine\DBAL\Connection $conn, \Doctrine\ORM\Configuration $config, \Doctrine\Common\EventManager $eventManager)
    {
        static $reflection;
        if (! $this->valueHolder27fb8) {
            $reflection = $reflection ?? new \ReflectionClass('Doctrine\\ORM\\EntityManager');
            $this->valueHolder27fb8 = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $this, 'Doctrine\\ORM\\EntityManager')->__invoke($this);
        }
        $this->valueHolder27fb8->__construct($conn, $config, $eventManager);
    }
    public function & __get($name)
    {
        $this->initializera8861 && ($this->initializera8861->__invoke($valueHolder27fb8, $this, '__get', ['name' => $name], $this->initializera8861) || 1) && $this->valueHolder27fb8 = $valueHolder27fb8;
        if (isset(self::$publicProperties091db[$name])) {
            return $this->valueHolder27fb8->$name;
        }
        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');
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
        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');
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
        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');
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
        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');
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
        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $this, 'Doctrine\\ORM\\EntityManager')->__invoke($this);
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
