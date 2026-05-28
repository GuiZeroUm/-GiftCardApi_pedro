<?php

namespace Tests\Feature;

use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JwtGiftCardApiTest extends TestCase
{
    use RefreshDatabase;

    private const USER_ID = '90de0b23-fea5-46e2-8ed6-288daf79f39c';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'jwt.issuers' => ['https://auth.test'],
            'jwt.audience' => 'internal-apis',
            'jwt.public_key_pem' => file_get_contents(__DIR__.'/../fixtures/jwt-public.pem'),
        ]);
    }

    public function test_rejeita_requisicao_sem_token(): void
    {
        $this->getJson('/api/giftcards')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Missing Authorization header']);
    }

    public function test_cria_e_lista_gift_cards_do_usuario(): void
    {
        $headers = ['Authorization' => 'Bearer '.$this->gerarToken()];

        $this->postJson('/api/giftcards', ['balance' => 100], $headers)
            ->assertCreated()
            ->assertJsonStructure(['id', 'code', 'balance', 'user_id']);

        $this->getJson('/api/giftcards', $headers)
            ->assertOk()
            ->assertJsonCount(1);
    }

    private function gerarToken(): string
    {
        $privateKey = file_get_contents(__DIR__.'/../fixtures/jwt-private.pem');
        $now = time();

        return JWT::encode([
            'iss' => 'https://auth.test',
            'aud' => 'internal-apis',
            'sub' => self::USER_ID,
            'iat' => $now,
            'exp' => $now + 900,
        ], $privateKey, 'RS256');
    }
}
