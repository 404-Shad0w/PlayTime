<?php

namespace shadow\timers\commands;

use muqsit\invmenu\InvMenu;
use muqsit\invmenu\type\InvMenuTypeIds;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\inventory\Inventory;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use pocketmine\item\Item;
use shadow\Loader;
use shadow\serialize\Serialize;

class SetRewardCommand extends Command
{

    public function __construct()
    {
        parent::__construct("playtimesetreward", "Configure playtime reward items", "/playtimesetreward <reward>");
        $this->setPermission("op.perms");
    }

    public function execute(CommandSender $sender, string $label, array $args): bool
    {
        if (!$sender instanceof Player) {
            $sender->sendMessage(TextFormat::RED . "This command can only be used by a player.");
            return true;
        }

        if (count($args) < 1) {
            $sender->sendMessage(TextFormat::RED . "Usage: /playtimesetreward <reward_name>");
            return true;
        }

        $rewardName = $args[0];
        $config = Loader::getInstance()->getConfig();
        $rewards = $config->get("playtimes", []);

        if (!isset($rewards[$rewardName])) {
            $sender->sendMessage(TextFormat::RED . "The reward '" . $rewardName . "' does not exist in config.yml.");
            return true;
        }

        $menu = InvMenu::create(InvMenuTypeIds::TYPE_CHEST);
        $menu->setName(TextFormat::colorize("&l&3Configure Reward: &f" . $rewardName));

        $existingItems = $rewards[$rewardName]["rewardItems"] ?? [];
        $invItems = [];
        foreach ($existingItems as $itemString) {
            $invItems[] = Serialize::deserialize($itemString);
        }
        $menu->getInventory()->setContents($invItems);

        $menu->setInventoryCloseListener(function (Player $player, Inventory $inventory) use ($rewardName): void {
            $items = $inventory->getContents();
            $itemsArray = [];
            foreach ($items as $item) {
                if (!$item->isNull()) {
                    $itemsArray[] = Serialize::serialize($item);
                }
            }

            $config = Loader::getInstance()->getConfig();
            $rewards = $config->get("playtimes", []);
            $rewards[$rewardName]["rewardItems"] = $itemsArray;
            $config->set("playtimes", $rewards);
            $config->save();

            $player->sendMessage(TextFormat::colorize("&aYou have successfully configured the '" . $rewardName . "' reward!"));
        });

        $menu->send($sender);

        return true;
    }
}