<?php

namespace shadow\menu;

use muqsit\invmenu\InvMenu;
use muqsit\invmenu\type\InvMenuTypeIds;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use pocketmine\item\Item;
use pocketmine\inventory\Inventory;
use shadow\Loader;
use shadow\serialize\Serialize;

class Menu
{
    public static function send(Player $player): void
    {
        $main = Loader::getInstance();
        $playTimeData = $main->getPlayTimeData();
        $playerTime = $playTimeData[$player->getName()] ?? 0;
        $config = $main->getConfig();
        $rewards = $config->get("playtimes", []);

        $menu = InvMenu::create(InvMenuTypeIds::TYPE_DOUBLE_CHEST);
        $menu->setName(TextFormat::colorize("&l&3PlayTime Rewards"));

        $inventory = $menu->getInventory();

        foreach ($rewards as $rewardName => $rewardData) {
            $requiredTime = $rewardData["time"] ?? 0;

            $icon = VanillaBlocks::CHEST()->asItem();
            $icon->setCustomName(TextFormat::colorize("&l&6Reward: &f" . $rewardName));
            $icon->setLore([
                TextFormat::colorize("&l&eRequired Time: &f" . $requiredTime . " seconds"),
                TextFormat::colorize("&l&aYour Time: &f" . $playerTime . " seconds"),
                TextFormat::colorize("&l&7-------------------")
            ]);

            if ($playerTime >= $requiredTime) {
                $icon = VanillaBlocks::END_PORTAL_FRAME()->asItem();
                $icon->setCustomName(TextFormat::colorize("&l&a&oClaim &f" . $rewardName));
                $icon->setLore([
                    TextFormat::colorize("&l&aClick to claim your reward!"),
                    TextFormat::colorize("&l&eRequired Time: &f" . $requiredTime . " seconds")
                ]);
            }
            $inventory->addItem($icon);
        }

        $menu->setListener(function (InvMenuTransaction $transaction): InvMenuTransactionResult {
            $player = $transaction->getPlayer();
            $item = $transaction->getItemClicked();
            $main = Loader::getInstance();
            $config = $main->getConfig();
            $rewards = $config->get("playtimes", []);

            foreach ($rewards as $rewardName => $rewardData) {
                if ($item->getName() === TextFormat::colorize("&l&a&oClaim &f" . $rewardName)) {
                    $itemsToGive = $rewardData["rewardItems"] ?? [];
                    if (!empty($itemsToGive)) {
                        foreach ($itemsToGive as $itemString) {
                            $itemToGive = Serialize::deserialize($itemString);
                            $player->getInventory()->addItem($itemToGive);
                        }
                        $player->sendMessage(TextFormat::colorize("&aYou have claimed the reward " . $rewardName . "!"));
                    } else {
                        $player->sendMessage(TextFormat::colorize("&cThis reward has no configured items."));
                    }
                    $player->removeCurrentWindow();
                    return $transaction->discard();
                }
            }
            return $transaction->discard();
        });

        $menu->send($player);
    }
}