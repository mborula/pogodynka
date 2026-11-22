<?php

namespace App\Repository;

use App\Entity\Location;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Location>
 */
class LocationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Location::class);
    }

    public function findByCountryAndCity(string $countryCode, string $city){
        $qb = $this->createQueryBuilder('l');
           $qb ->andWhere('l.country = :country')
            ->setParameter('country', $countryCode)
            ->andWhere('l.city = :city')
            ->setParameter('city', $city);
        $query = $qb->getQuery();
        $result = $query->getResult();
        return $result;
    }
}
