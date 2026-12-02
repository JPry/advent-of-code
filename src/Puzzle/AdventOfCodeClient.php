<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Puzzle;

use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use JPry\AdventOfCode\Config\AdventOfCodeConfig;
use RuntimeException;

final readonly class AdventOfCodeClient
{
	public function __construct(
		private AdventOfCodeConfig $config,
	) {}

	public function hasSession(): bool
	{
		return null !== $this->config->session && '' !== $this->config->session;
	}

	/**
	 * @throws RuntimeException
	 */
	public function fetchInput(PuzzleDay $puzzle): string
	{
		if (!$this->hasSession()) {
			throw new RuntimeException('AOC_SESSION is not set. Copy .env.sample to .env and add your session cookie.');
		}

		try {
			$response = $this->client()->get("/{$puzzle->year}/day/{$puzzle->day}/input");
		} catch (RequestException $e) {
			$status = $e->getResponse()?->getStatusCode();
			$body = trim((string) $e->getResponse()?->getBody());
			$hint = match ($status) {
				400, 500 => ' Your AOC_SESSION may have expired.',
				404 => ' The puzzle may not be unlocked yet.',
				default => '',
			};

			throw new RuntimeException(
				sprintf('Request failed (%s): %s%s', $status ?? 'no response', $body ?: $e->getMessage(), $hint),
				previous: $e
			);
		} catch (GuzzleException $e) {
			throw new RuntimeException("Request failed: {$e->getMessage()}", previous: $e);
		}

		return (string) $response->getBody();
	}

	private function client(): Client
	{
		$host = (string) parse_url($this->config->baseUri, PHP_URL_HOST);

		return new Client([
			'base_uri' => $this->config->baseUri,
			'headers' => ['User-Agent' => $this->config->userAgent],
			'cookies' => CookieJar::fromArray(['session' => $this->config->session], $host),
		]);
	}
}
