<?php
/**
 * Created by PhpStorm.
 * User: Truonghm
 * Date: 2019-07-24
 * Time: 11:18
 */

namespace SellCheck\Service;


use Doctrine\ORM\Query;
use Grocery\Entity\Grocery;
use Doctrine\ORM\Query\ResultSetMapping;
use Doctrine\ORM\Query\ResultSetMappingBuilder;
use Grocery\Entity\GroceryInOut;
use GroceryCat\Entity\GroceryCat;
use Hotels\Service\HotelManage;
use Product\Entity\ProductActivity;
use Sulde\Service\Common\SessionManager;

class SellCheckManager
{

    private $entityManager;

    public function __construct($entityManager)
    {
        $this->entityManager=$entityManager;
    }

    public function getMissedScans($p_fromDate, $p_toDate,$searchText)
    {
        $configuration = $this->entityManager->getConfiguration();
        $configuration->addCustomStringFunction('DATE_FORMAT', 'DoctrineExtensions\Query\Mysql\DateFormat');

        $queryBuilder = $this->entityManager->createQueryBuilder();
        $queryBuilder->select("p.id as product_id,p.name,p.code,p.weight,p.inventory,p.inventory_check, pa.change as number_change, pa.created_date, pa.note, pu.name as unit_name")
            ->from(ProductActivity::class, 'pa')
            ->innerJoin('pa.product', 'p')
            ->innerJoin('p.unit', 'pu')
            ->where("pa.note LIKE :searchText")
            ->andWhere("DATE_FORMAT(pa.created_date,'%Y-%m-%d') >=:fromDate")
            ->andWhere("DATE_FORMAT(pa.created_date,'%Y-%m-%d') <=:toDate")
            ->setParameter('fromDate', $p_fromDate)
            ->setParameter('toDate', $p_toDate)
            ->setParameter('searchText', '%'.$searchText.'%')
            ->orderBy("pa.created_date","DESC")
            ->setFirstResult(0)
            ->setMaxResults(100);
        return $queryBuilder->getQuery()->getResult();
    }

}