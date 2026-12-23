<?php

class EntityManager_9a5be93 extends \Doctrine\ORM\EntityManager implements \ProxyManager\Proxy\VirtualProxyInterface
{
    /**
     * @var \Doctrine\ORM\EntityManager|null wrapped object, if the proxy is initialized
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

    public function getConnection()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getConnection', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getConnection();
    }

    public function getMetadataFactory()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getMetadataFactory', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getMetadataFactory();
    }

    public function getExpressionBuilder()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getExpressionBuilder', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getExpressionBuilder();
    }

    public function beginTransaction()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'beginTransaction', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->beginTransaction();
    }

    public function getCache()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getCache', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getCache();
    }

    public function transactional($func)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'transactional', array('func' => $func), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->transactional($func);
    }

    public function wrapInTransaction(callable $func)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'wrapInTransaction', array('func' => $func), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->wrapInTransaction($func);
    }

    public function commit()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'commit', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->commit();
    }

    public function rollback()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'rollback', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->rollback();
    }

    public function getClassMetadata($className)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getClassMetadata', array('className' => $className), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getClassMetadata($className);
    }

    public function createQuery($dql = '')
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'createQuery', array('dql' => $dql), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->createQuery($dql);
    }

    public function createNamedQuery($name)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'createNamedQuery', array('name' => $name), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->createNamedQuery($name);
    }

    public function createNativeQuery($sql, \Doctrine\ORM\Query\ResultSetMapping $rsm)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'createNativeQuery', array('sql' => $sql, 'rsm' => $rsm), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->createNativeQuery($sql, $rsm);
    }

    public function createNamedNativeQuery($name)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'createNamedNativeQuery', array('name' => $name), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->createNamedNativeQuery($name);
    }

    public function createQueryBuilder()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'createQueryBuilder', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->createQueryBuilder();
    }

    public function flush($entity = null)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'flush', array('entity' => $entity), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->flush($entity);
    }

    public function find($className, $id, $lockMode = null, $lockVersion = null)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'find', array('className' => $className, 'id' => $id, 'lockMode' => $lockMode, 'lockVersion' => $lockVersion), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->find($className, $id, $lockMode, $lockVersion);
    }

    public function getReference($entityName, $id)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getReference', array('entityName' => $entityName, 'id' => $id), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getReference($entityName, $id);
    }

    public function getPartialReference($entityName, $identifier)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getPartialReference', array('entityName' => $entityName, 'identifier' => $identifier), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getPartialReference($entityName, $identifier);
    }

    public function clear($entityName = null)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'clear', array('entityName' => $entityName), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->clear($entityName);
    }

    public function close()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'close', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->close();
    }

    public function persist($entity)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'persist', array('entity' => $entity), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->persist($entity);
    }

    public function remove($entity)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'remove', array('entity' => $entity), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->remove($entity);
    }

    public function refresh($entity)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'refresh', array('entity' => $entity), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->refresh($entity);
    }

    public function detach($entity)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'detach', array('entity' => $entity), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->detach($entity);
    }

    public function merge($entity)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'merge', array('entity' => $entity), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->merge($entity);
    }

    public function copy($entity, $deep = false)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'copy', array('entity' => $entity, 'deep' => $deep), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->copy($entity, $deep);
    }

    public function lock($entity, $lockMode, $lockVersion = null)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'lock', array('entity' => $entity, 'lockMode' => $lockMode, 'lockVersion' => $lockVersion), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->lock($entity, $lockMode, $lockVersion);
    }

    public function getRepository($entityName)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getRepository', array('entityName' => $entityName), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getRepository($entityName);
    }

    public function contains($entity)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'contains', array('entity' => $entity), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->contains($entity);
    }

    public function getEventManager()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getEventManager', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getEventManager();
    }

    public function getConfiguration()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getConfiguration', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getConfiguration();
    }

    public function isOpen()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'isOpen', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->isOpen();
    }

    public function getUnitOfWork()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getUnitOfWork', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getUnitOfWork();
    }

    public function getHydrator($hydrationMode)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getHydrator', array('hydrationMode' => $hydrationMode), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getHydrator($hydrationMode);
    }

    public function newHydrator($hydrationMode)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'newHydrator', array('hydrationMode' => $hydrationMode), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->newHydrator($hydrationMode);
    }

    public function getProxyFactory()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getProxyFactory', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getProxyFactory();
    }

    public function initializeObject($obj)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'initializeObject', array('obj' => $obj), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->initializeObject($obj);
    }

    public function getFilters()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'getFilters', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->getFilters();
    }

    public function isFiltersStateClean()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'isFiltersStateClean', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->isFiltersStateClean();
    }

    public function hasFilters()
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, 'hasFilters', array(), $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        return $this->valueHolderd2bd9->hasFilters();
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

        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $instance, 'Doctrine\\ORM\\EntityManager')->__invoke($instance);

        $instance->initializerb3f7e = $initializer;

        return $instance;
    }

    protected function __construct(\Doctrine\DBAL\Connection $conn, \Doctrine\ORM\Configuration $config, \Doctrine\Common\EventManager $eventManager)
    {
        static $reflection;

        if (! $this->valueHolderd2bd9) {
            $reflection = $reflection ?? new \ReflectionClass('Doctrine\\ORM\\EntityManager');
            $this->valueHolderd2bd9 = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $this, 'Doctrine\\ORM\\EntityManager')->__invoke($this);

        }

        $this->valueHolderd2bd9->__construct($conn, $config, $eventManager);
    }

    public function & __get($name)
    {
        $this->initializerb3f7e && ($this->initializerb3f7e->__invoke($valueHolderd2bd9, $this, '__get', ['name' => $name], $this->initializerb3f7e) || 1) && $this->valueHolderd2bd9 = $valueHolderd2bd9;

        if (isset(self::$publicProperties0dc9d[$name])) {
            return $this->valueHolderd2bd9->$name;
        }

        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');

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

        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');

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

        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');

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

        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');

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
        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $this, 'Doctrine\\ORM\\EntityManager')->__invoke($this);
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
