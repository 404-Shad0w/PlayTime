<?php

namespace shadow\menu;

use muqsit\invmenu\InvMenu;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use muqsit\invmenu\type\InvMenuTypeIds;
use pocketmine\block\utils\DyeColor;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use shadow\Loader;
use shadow\serialize\Serialize;

class Menu
{
    public static function send(Player $player): void
    {
        $main = Loader::getInstance();
        $playTimeData = $main->getPlayTimeData();
        $config = $main->getConfig();
        $rewards = $config->get("playtimes", []);
        $twoDaysInSeconds = 172800;

        if (!is_array($playTimeData)) {
            $playTimeData = [];
        }

        $playerData = $playTimeData[$player->getName()] ?? ["playTime" => 0, "last_claim" => []];
        if (!is_array($playerData)) {
            $playerData = ["playTime" => (int)$playerData, "last_claim" => []];
        }

        $playerTime = $playerData["playTime"];
        $lastClaims = $playerData["last_claim"];

        $menu = InvMenu::create(InvMenuTypeIds::TYPE_DOUBLE_CHEST);
        $menu->setName(TextFormat::colorize("&l&3PlayTime Rewards"));

        $inventory = $menu->getInventory();
        $inventory->clearAll();

        $hours = floor($playerTime / 3600);
        $minutes = floor(($playerTime % 3600) / 60);
        $seconds = $playerTime % 60;

        $clock = VanillaItems::CLOCK();
        $clock->setCustomName(TextFormat::colorize("&eTiempo Online: &f{$hours}h {$minutes}m {$seconds}s"));
        $inventory->setItem(4, $clock);

        $startSlot = 19;
        $index = 0;

        foreach ($rewards as $rewardName => $rewardData) {
            $requiredTime = $rewardData["time"] ?? 0;
            $lastClaimTime = $lastClaims[$rewardName] ?? 0;
            $canClaim = $playerTime >= $requiredTime;
            $onCooldown = (time() - $lastClaimTime) < $twoDaysInSeconds;

            $icon = $canClaim && !$onCooldown ? VanillaItems::DYE()->setColor(DyeColor::GREEN()) : VanillaItems::DYE()->setColor(DyeColor::RED()); // Verde si puede, rojo si no
            $icon->setCustomName(
                TextFormat::colorize(($canClaim && !$onCooldown ? "&a" : "&c") . $rewardName)
            );

            $icon->setLore([
                TextFormat::colorize("&7Requiere: &f{$requiredTime} segundos"),
                TextFormat::colorize("&7Tu tiempo: &f{$playerTime} segundos"),
            ]);

            $inventory->setItem($startSlot + $index, $icon);
            $index++;
        }

        $menu->setListener(function (InvMenuTransaction $transaction) use ($main, $rewards, $twoDaysInSeconds): InvMenuTransactionResult {
            $player = $transaction->getPlayer();
            $item = $transaction->getItemClicked();

            $localPlayTimeData = $main->getPlayTimeData();
            if (!is_array($localPlayTimeData)) {
                $localPlayTimeData = [];
            }

            $playerData = $localPlayTimeData[$player->getName()] ?? ["playTime" => 0, "last_claim" => []];
            if (!is_array($playerData)) {
                $playerData = ["playTime" => (int)$playerData, "last_claim" => []];
            }

            $playerTime = $playerData["playTime"];
            $lastClaims = $playerData["last_claim"];

            foreach ($rewards as $rewardName => $rewardData) {
                if (TextFormat::clean($item->getCustomName()) === $rewardName) {
                    $requiredTime = $rewardData["time"] ?? 0;
                    $lastClaimTime = $lastClaims[$rewardName] ?? 0;
                    $onCooldown = (time() - $lastClaimTime) < $twoDaysInSeconds;

                    if ($onCooldown) {
                        $remainingTime = $twoDaysInSeconds - (time() - $lastClaimTime);
                        $hours = floor($remainingTime / 3600);
                        $minutes = floor(($remainingTime % 3600) / 60);
                        $seconds = $remainingTime % 60;
                        $player->sendMessage(TextFormat::colorize("&cYa reclamaste este reward! Disponible en {$hours}h {$minutes}m {$seconds}s."));
                        return $transaction->discard();
                    }

                    if ($playerTime < $requiredTime) {
                        $player->sendMessage(TextFormat::colorize("&cNo tienes suficiente tiempo para reclamar este reward."));
                        return $transaction->discard();
                    }

                    $itemsToGive = $rewardData["rewardItems"] ?? [];
                    if (!empty($itemsToGive)) {
                        foreach ($itemsToGive as $itemString) {
                            $itemToGive = Serialize::deserialize($itemString);
                            $player->getInventory()->addItem($itemToGive);
                        }
                        $player->sendMessage(TextFormat::colorize("&aHas reclamado el reward {$rewardName}!"));

                        $playerData["last_claim"][$rewardName] = time();
                        $localPlayTimeData[$player->getName()] = $playerData;
                        $main->setPlayTimeData($localPlayTimeData);
                        $main->playTimeConfig->setAll($localPlayTimeData);
                        $main->playTimeConfig->save();
                    } else {
                        $player->sendMessage(TextFormat::colorize("&cEste reward no tiene items configurados."));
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
