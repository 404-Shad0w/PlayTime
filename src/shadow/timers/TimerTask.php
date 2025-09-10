<?php

namespace shadow\timers;

use pocketmine\scheduler\Task;
use pocketmine\item\Item;
use pocketmine\Server;
use shadow\Loader;

class TimerTask extends Task
{
    public function onRun(): void
    {
        $loader = Loader::getInstance();
        $playTimes = $loader->getPlayTimeData();
        $onlinePlayers = Server::getInstance()->getOnlinePlayers();

        foreach ($onlinePlayers as $player) {
            $name = $player->getName();
            if (!isset($playTimes[$name])) {
                $playTimes[$name] = 0;
            }
            $playTimes[$name]++;
        }

        $loader->setPlayTimeData($playTimes);

        static $saveCounter = 0;
        $saveCounter++;
        if ($saveCounter >= 60) {
            $loader->playTimeConfig->setAll($loader->getPlayTimeData());
            $loader->playTimeConfig->save();
            Server::getInstance()->getLogger()->info("PlayTime data saved.");
            $saveCounter = 0;
        }
    }
}