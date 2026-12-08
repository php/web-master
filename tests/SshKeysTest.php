<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\Attributes\Test;

require_once __DIR__ .'/../include/functions.inc';

class SshKeysTest extends \PHPUnit\Framework\TestCase
{
    #[Test]
    #[TestWith([1, 'ssh-rsa key-base64-goes-here test@example.com'])]
    #[TestWith([1, 'ssh-ed25519 key-base64-goes-here test@example.com'])]
    #[TestWith([1, 'ecdsa-sha2-nistp256 key-base64-goes-here test@example.com'])]
    #[TestWith([1, 'ecdsa-sha2-nistp384 key-base64-goes-here test@example.com'])]
    #[TestWith([1, 'ecdsa-sha2-nistp521 key-base64-goes-here test@example.com'])]
    #[TestWith([1, 'ssh-dss key-base64-goes-here test@example.com'])]
    #[TestWith([0, 'something-invalid but-with three-blocks'])]
    #[TestWith([0, 'ssh-dsa key-base64-goes-here test@example.com'])]
    public function get_ssh_keys(int $expected, string $payload)
    {
        $result = get_ssh_keys($payload);
        $this->assertCount($expected, $result);
    }
}
