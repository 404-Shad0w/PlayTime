<?php

namespace shadow;

use muqsit\invmenu\InvMenuHandler;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;
use pocketmine\utils\SingletonTrait;
use shadow\timers\commands\RewardsCommand;
use shadow\timers\commands\SetRewardCommand;
use shadow\timers\TimerTask;

class Loader extends PluginBase implements Listener
{
    use SingletonTrait;

    public Config $playTimeConfig;
    public array $playTimeData = [];

    protected function onLoad(): void
    {
        self::setInstance($this);
    }

    protected function onEnable(): void
    {
        if (!InvMenuHandler::isRegistered()) {
            InvMenuHandler::register($this);
        }

        $this->saveDefaultConfig();
        $this->saveResource("playtime.json");

        $this->playTimeConfig = new Config($this->getDataFolder() . "playtime.json", Config::JSON);
        $this->playTimeData = $this->playTimeConfig->getAll();

        if (!is_array($this->playTimeData)) {
            $this->playTimeData = [];
        }


        Loader::getInstance()->getScheduler()->scheduleRepeatingTask(new TimerTask(), 20);
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->getServer()->getCommandMap()->registerAll('playtime', [
            new SetRewardCommand(),
            new RewardsCommand()
        ]);
    }

    protected function onDisable(): void
    {
        $this->playTimeConfig->setAll($this->playTimeData);
        $this->playTimeConfig->save();
    }

    public function onPlayerJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();
        $name = $player->getName();
        if (!isset($this->playTimeData[$name])) {
            $this->playTimeData[$name] = ["playTime" => 0, "last_claim" => []];
        }
    }

    public function onPlayerQuit(PlayerQuitEvent $event): void
    {
        $name = $event->getPlayer()->getName();
        $this->playTimeConfig->setAll($this->playTimeData);
        $this->playTimeConfig->save();
    }

    public function getPlayTimeData(): array
    {
        return $this->playTimeData;
    }

    public function setPlayTimeData(array $data): void
    {
        $this->playTimeData = $data;
    }
}