<?php


namespace LandingBundle\Services;

use Cocur\Slugify\Slugify as BaseSlugify;


class Slugify
{
    private $slugify;

    public function __construct()
    {
        $this->slugify = new BaseSlugify();
    }

    public function slugify($string)
    {
        return $this->slugify->slugify($string);
    }


//    public function slugify($url)
//    {
//        $url = trim($url);
//        $url = str_replace(" ", "-", $url);
//        $url = str_replace("/", "-slash-", $url);
//        return rawurlencode($url);
//    }
}


