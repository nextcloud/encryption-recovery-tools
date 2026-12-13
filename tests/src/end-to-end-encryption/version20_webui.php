<?php
// use prepared test setup
include_once(__DIR__."/main.php");

final class version20_webui extends main {
	const EXTERNAL_STORAGES = [];
	const SOURCEPATHS       = [];
	const TEST_MNEMONICS    = ["test"  => "garage license iron correct faculty chase enough melt bike film refuse normal"];
	const USER_MNEMONICS    = ["admin" => "calm select knife market obscure jelly card permit trim asset crazy basic"];
	const VERSION           = "version20_webui";
}
