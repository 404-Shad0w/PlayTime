<?php

namespace shadow\timers;

use shadow\Loader;

class TimerManager
{

    public function __construct()
    {
        Loader::getInstance()->getScheduler()->scheduleRepeatingTask(new TimerTask(), 20);
        Loader::getInstance()->getLogger()->info("Temporizador de juego iniciado.");
    }
}