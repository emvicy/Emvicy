<?php

/**
 * @name $MVCDataType
 */
namespace MVC\DataType;

use MVC\DataType\DTValue;
use MVC\MVCTrait\TraitDataType;

class DTCacheConfig
{
	use TraitDataType;

	public const DTHASH = '5c13378dcb191ccb84723f2763c8a150';

	/**
	 * @required true
	 * @var bool
	 */
	protected $bCaching;

	/**
	 * @required true
	 * @var string
	 */
	protected $sCacheDir;

	/**
	 * @required true
	 * @var int
	 */
	protected $iDeleteAfterMinutes;

	/**
	 * @required true
	 * @var string
	 */
	protected $sBinRemove;

	/**
	 * @required true
	 * @var string
	 */
	protected $sBinFind;

	/**
	 * @required true
	 * @var string
	 */
	protected $sBinGrep;

	/**
	 * DTCacheConfig constructor.
	 * @param DTValue $oDTValue
	 * @throws \ReflectionException 
	 */
	protected function __construct(DTValue $oDTValue)
	{
		\MVC\Event::run('DTCacheConfig.__construct.before', $oDTValue);
		$aData = $oDTValue->get_mValue();
		$this->bCaching = false;
		$this->sCacheDir = "/tmp";
		$this->iDeleteAfterMinutes = 1440;
		$this->sBinRemove = "/usr/bin/rm";
		$this->sBinFind = "/usr/bin/find";
		$this->sBinGrep = "/usr/bin/grep";
		$this->setProperties($oDTValue);

		$oDTValue = DTValue::create()->set_mValue($aData); 
		\MVC\Event::run('DTCacheConfig.__construct.after', $oDTValue);
	}

    /**
     * @param array<array-key, mixed>|null $aData
     * @return DTCacheConfig
     * @throws \ReflectionException
     */
    public static function create(?array $aData = array())
    {            
        (null === $aData) ? $aData = array() : false;
        $oDTValue = DTValue::create()->set_mValue($aData);
		\MVC\Event::run('DTCacheConfig.create.before', $oDTValue);
		$oObject = new self($oDTValue);
        $oDTValue = DTValue::create()->set_mValue($oObject); \MVC\Event::run('DTCacheConfig.create.after', $oDTValue);

        return $oDTValue->get_mValue();
    }

	/**
	 * @param bool $mValue 
	 * @return $this
	 * @throws \ReflectionException
	 */
	public function set_bCaching(bool $mValue)
	{
		$oDTValue = DTValue::create()->set_mValue($mValue); 
		\MVC\Event::run('DTCacheConfig.set_bCaching.before', $oDTValue);
		$this->bCaching =  (bool) $oDTValue->get_mValue() ;

		return $this;
	}

	/**
	 * @param string $mValue 
	 * @return $this
	 * @throws \ReflectionException
	 */
	public function set_sCacheDir(string $mValue)
	{
		$oDTValue = DTValue::create()->set_mValue($mValue); 
		\MVC\Event::run('DTCacheConfig.set_sCacheDir.before', $oDTValue);
		$this->sCacheDir =  (string) $oDTValue->get_mValue() ;

		return $this;
	}

	/**
	 * @param int $mValue 
	 * @return $this
	 * @throws \ReflectionException
	 */
	public function set_iDeleteAfterMinutes(int $mValue)
	{
		$oDTValue = DTValue::create()->set_mValue($mValue); 
		\MVC\Event::run('DTCacheConfig.set_iDeleteAfterMinutes.before', $oDTValue);
		$this->iDeleteAfterMinutes =  (int) $oDTValue->get_mValue() ;

		return $this;
	}

	/**
	 * @param string $mValue 
	 * @return $this
	 * @throws \ReflectionException
	 */
	public function set_sBinRemove(string $mValue)
	{
		$oDTValue = DTValue::create()->set_mValue($mValue); 
		\MVC\Event::run('DTCacheConfig.set_sBinRemove.before', $oDTValue);
		$this->sBinRemove =  (string) $oDTValue->get_mValue() ;

		return $this;
	}

	/**
	 * @param string $mValue 
	 * @return $this
	 * @throws \ReflectionException
	 */
	public function set_sBinFind(string $mValue)
	{
		$oDTValue = DTValue::create()->set_mValue($mValue); 
		\MVC\Event::run('DTCacheConfig.set_sBinFind.before', $oDTValue);
		$this->sBinFind =  (string) $oDTValue->get_mValue() ;

		return $this;
	}

	/**
	 * @param string $mValue 
	 * @return $this
	 * @throws \ReflectionException
	 */
	public function set_sBinGrep(string $mValue)
	{
		$oDTValue = DTValue::create()->set_mValue($mValue); 
		\MVC\Event::run('DTCacheConfig.set_sBinGrep.before', $oDTValue);
		$this->sBinGrep =  (string) $oDTValue->get_mValue() ;

		return $this;
	}

	/**
	 * @return bool
	 * @throws \ReflectionException
	 */
	public function get_bCaching() : bool
	{
		$oDTValue = DTValue::create()->set_mValue($this->bCaching); 
		\MVC\Event::run('DTCacheConfig.get_bCaching.before', $oDTValue);

		return $oDTValue->get_mValue();
	}

	/**
	 * @return string
	 * @throws \ReflectionException
	 */
	public function get_sCacheDir() : string
	{
		$oDTValue = DTValue::create()->set_mValue($this->sCacheDir); 
		\MVC\Event::run('DTCacheConfig.get_sCacheDir.before', $oDTValue);

		return $oDTValue->get_mValue();
	}

	/**
	 * @return int
	 * @throws \ReflectionException
	 */
	public function get_iDeleteAfterMinutes() : int
	{
		$oDTValue = DTValue::create()->set_mValue($this->iDeleteAfterMinutes); 
		\MVC\Event::run('DTCacheConfig.get_iDeleteAfterMinutes.before', $oDTValue);

		return $oDTValue->get_mValue();
	}

	/**
	 * @return string
	 * @throws \ReflectionException
	 */
	public function get_sBinRemove() : string
	{
		$oDTValue = DTValue::create()->set_mValue($this->sBinRemove); 
		\MVC\Event::run('DTCacheConfig.get_sBinRemove.before', $oDTValue);

		return $oDTValue->get_mValue();
	}

	/**
	 * @return string
	 * @throws \ReflectionException
	 */
	public function get_sBinFind() : string
	{
		$oDTValue = DTValue::create()->set_mValue($this->sBinFind); 
		\MVC\Event::run('DTCacheConfig.get_sBinFind.before', $oDTValue);

		return $oDTValue->get_mValue();
	}

	/**
	 * @return string
	 * @throws \ReflectionException
	 */
	public function get_sBinGrep() : string
	{
		$oDTValue = DTValue::create()->set_mValue($this->sBinGrep); 
		\MVC\Event::run('DTCacheConfig.get_sBinGrep.before', $oDTValue);

		return $oDTValue->get_mValue();
	}

	/**
	 * @return string
	 */
	public static function getPropertyName_bCaching()
	{
        return 'bCaching';
	}

	/**
	 * @return string
	 */
	public static function getPropertyName_sCacheDir()
	{
        return 'sCacheDir';
	}

	/**
	 * @return string
	 */
	public static function getPropertyName_iDeleteAfterMinutes()
	{
        return 'iDeleteAfterMinutes';
	}

	/**
	 * @return string
	 */
	public static function getPropertyName_sBinRemove()
	{
        return 'sBinRemove';
	}

	/**
	 * @return string
	 */
	public static function getPropertyName_sBinFind()
	{
        return 'sBinFind';
	}

	/**
	 * @return string
	 */
	public static function getPropertyName_sBinGrep()
	{
        return 'sBinGrep';
	}

	/**
	 * @return string JSON
	 */
	public function __toString()
	{
        return ($this->getPropertyJson() ?: '');
	}

	/**
	 * @return false|string
	 */
	public function getPropertyJson()
	{
        return json_encode(\MVC\Convert::objectToArray($this));
	}

	/**
	 * @return array<array-key, mixed>
	 */
	public function getPropertyArray()
	{
        return get_object_vars($this);
	}

	/**
	 * @return array<array-key, mixed>
	 * @throws \ReflectionException
	 */
	public function getConstantArray()
	{
		$oReflectionClass = new \ReflectionClass($this);
		$aConstant = $oReflectionClass->getConstants();

		return $aConstant;
	}

	/**
	 * @return $this
	 */
	public function flushProperties()
	{
		foreach ($this->getPropertyArray() as $sKey => $mValue)
		{
			$sMethod = 'set_' . $sKey;

			if (method_exists($this, $sMethod)) 
			{
				$this->$sMethod('');
			}
		}

		return $this;
	}

}
