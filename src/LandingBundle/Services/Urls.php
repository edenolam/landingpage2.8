<?php

namespace LandingBundle\Services;

class Urls
{
    private $targetDir;

    public function __construct($targetDir)
    {
        $this->targetDir = $targetDir;
    }

    public function urlExist($url)
    {
        $urlName = $this->targetDir . "/" . $url;
        return file_exists($urlName);
    }


}
