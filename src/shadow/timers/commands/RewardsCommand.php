<?php

namespace shadow\timers\commands;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use shadow\menu\Menu;

class RewardsCommand extends Command
{

    public function __construct()
    {
        parent::__construct("rewards", "Configura los items de una recompensa de PlayTime", "/playtimesetreward <reward>");
        $this->setPermission("op.perms");
    }

    public function execute(CommandSender $player, string $label, array $args): void
    {
        if ($player instanceof Player) {
            Menu::send($player);
        }
    }
}