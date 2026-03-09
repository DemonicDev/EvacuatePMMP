<?php

namespace DemonicDev;

use pocketmine\event\plugin\PluginDisableEvent;
use pocketmine\plugin\PluginBase;
use pocketmine\event\Listener;
use pocketmine\Server;
class evacuate extends PluginBase implements Listener{

    private string $ip = "";
    private int $port = 19132;
    //private bool $report = false;

    public function onEnable(): void{
        $config = $this->getConfig();
        if($config->get("eventbasedcall", false)) $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->ip = $config->get("ip");
        $this->port = $config->get("port");
        //$this->report = $config->get("reportcrash)
    }

    public function onDisable(): void{
        $this->try_evacuate();
    }

    /** PluginDisableEvent is called when a Plugin is disabled, which mainly happens if a plugin crashes, if i am not wrong */
    public function on_crash(PluginDisableEvent $event){
        //tbh we do not need the $event variable
        $this->try_evacuate();
    }

    private function try_evacuate(): void{
        foreach(Server::getInstance()->getOnlinePlayers() as $player){
            try {
                $player->transfer(
                    $this->ip,
                    $this->port
                );
            }catch(\Exception $e){} //idk why i put here a try catch, but why not
        }
    }

}