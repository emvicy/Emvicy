<?php
/**
 * DbPDO.php
 *
 * @package Emvicy
 * @copyright ueffing.net
 * @author Guido K.B.W. Üffing <emvicy@ueffing.net>
 * @license GNU GENERAL PUBLIC LICENSE Version 3. See application/doc/COPYING
 */

/**
 * @name $DBModel
 */
namespace MVC\DB\Model;

use MVC\Event;
use MVC\Log;

/**
 * Class DbPDO
 * @package DB\Model
 */
class DbPDO extends \PDO
{
    /**
     * DbPDO constructor.
     * @param array<array-key, mixed> $aConfig
     */
    public function __construct(array $aConfig = array())
    {
        parent::__construct(
            $aConfig['db']['type'] . ':'
            . 'host=' . $aConfig['db']['host'] . ';'
            . 'port=' . $aConfig['db']['port'] . ';'
            . 'dbname=' . $aConfig['db']['dbname'] . ';',
            $aConfig['db']['username'],
            $aConfig['db']['password']
            /** @todo ssl options; options in general */
//            // if SSL
//            ,array(
//                    \PDO::MYSQL_ATTR_SSL_KEY    => '/path/to/client-key.pem',
//                    \PDO::MYSQL_ATTR_SSL_CERT   => '/path/to/client-cert.pem',
//                    \PDO::MYSQL_ATTR_SSL_CA     => '/path/to/ca-cert.pem'
//            )
        );
    }

    /**
     * @param string   $sSql
     * @param int|null $iFetchMode
     * @param          ...$fetch_mode_args
     * @return false|\PDOStatement
     * @throws \ReflectionException
     */
    #[\ReturnTypeWillChange]
    public function query(string $sSql, ?int $iFetchMode = null, ...$fetch_mode_args)
    {
        Event::run('mvc.db.model.dbpdo.query.sql', $sSql . (' /* ' . Log::prepareDebug(debug_backtrace(limit: 1)) . ' */ ') . "\n");
        return parent::query($sSql, $iFetchMode, ...$fetch_mode_args);
    }

    /**
     * @param string $sSql
     * @return array<array-key, mixed>
     * @throws \ReflectionException
     */
    public function fetchAll(string $sSql = '') : array
    {
        Event::run('mvc.db.model.dbpdo.fetchAll.sql', $sSql . (' /* ' . Log::prepareDebug(debug_backtrace(limit: 1)) . ' */ ') . "\n");
        $oStmt = $this->query($sSql);

        if (gettype($oStmt) != 'object')
        {
            return array();
        }

        $aResult = $oStmt->fetchAll(\PDO::FETCH_ASSOC);
        $oStmt->closeCursor();

        return $aResult;
    }

    /**
     * @param string $sSql
     * @return mixed
     * @throws \ReflectionException
     */
    public function fetchRow(string $sSql = '')
    {
        Event::run('mvc.db.model.dbpdo.fetchRow.sql', $sSql . (' /* ' . Log::prepareDebug(debug_backtrace(limit: 1)) . ' */ ') . "\n");
        $oStmt = $this->query($sSql);

        if (false === $oStmt)
        {
            return false;
        }

        $aRow = $oStmt->fetch(\PDO::FETCH_ASSOC);
        $oStmt->closeCursor();

        return $aRow;
    }
}
