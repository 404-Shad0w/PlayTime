<?php

namespace shadow\timers\commands;

use muqsit\invmenu\InvMenu;
use muqsit\invmenu\type\InvMenuTypeIds;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\inventory\Inventory;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use shadow\Loader;
use shadow\menu\Menu;
use shadow\serialize\Serialize;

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