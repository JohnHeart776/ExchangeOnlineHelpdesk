<?php

class AiService
{

	public static function getRepsonse(string $userPrompt): string
	{

		$client = self::getClient();
		if (!$client) {
			throw new Exception("Invalid AI Client obtained");
		}

		return $client->getResponseString($userPrompt);
	}

	public static function getClient(): ?AiClientInterface
	{
		$aiEnabled = Config::get("ai.enable");
		if (!$aiEnabled) {
			return null;
		}

		return new OpenAiClient(OpenAiApiAuthenticator::getDefault());
	}

	public static function createPayloadElement(string $role, array $content)
	{
		return [
			'role' => $role,
			'content' => $content,
		];
	}

}
