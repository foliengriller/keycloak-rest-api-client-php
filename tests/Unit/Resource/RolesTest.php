<?php

declare(strict_types=1);

namespace Fschmtt\Keycloak\Test\Unit\Resource;

use Fschmtt\Keycloak\Collection\RoleCollection;
use Fschmtt\Keycloak\Http\Command;
use Fschmtt\Keycloak\Http\CommandExecutor;
use Fschmtt\Keycloak\Http\Method;
use Fschmtt\Keycloak\Http\Query;
use Fschmtt\Keycloak\Http\QueryExecutor;
use Fschmtt\Keycloak\Representation\Role;
use Fschmtt\Keycloak\Resource\Roles;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

#[CoversClass(Roles::class)]
class RolesTest extends TestCase
{
    public function testGetAllRoles(): void
    {
        $query = new Query(
            '/admin/realms/{realm}/roles',
            RoleCollection::class,
            [
                'realm' => 'test-realm',
            ],
        );

        $clientCollection = new RoleCollection([
            new Role(id: 'test-role-1'),
            new Role(id: 'test-role-2'),
        ]);

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($clientCollection);

        $clients = new Roles(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
            'test-realm',
        );

        static::assertSame(
            $clientCollection,
            $clients->all(realm: 'test-realm'),
        );
    }

    public function testGetRole(): void
    {
        $query = new Query(
            '/admin/realms/{realm}/roles/{roleName}',
            Role::class,
            [
                'realm' => 'test-realm',
                'roleName' => 'test-role',
            ],
        );

        $client = new Role(id: 'test-role-1');

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($client);

        $clients = new Roles(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
            'test-realm',
        );

        static::assertSame(
            $client,
            $clients->get('test-role', realm: 'test-realm'),
        );
    }

    public function testCreateRole(): void
    {
        $createdRole = new Role(id: 'uuid', name: 'created-role');

        $command = new Command(
            '/admin/realms/{realm}/roles',
            Method::POST,
            [
                'realm' => 'test-realm',
            ],
            $createdRole,
        );

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command);

        $roles = new Roles(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'test-realm',
        );

        $roles->create($createdRole, realm: 'test-realm');
    }

    public function testDeleteRole(): void
    {
        $deletedRole = new Role(name: 'deleted-role');
        $deletedRoleName = $deletedRole->getName();

        static::assertIsString($deletedRoleName);

        $command = new Command(
            '/admin/realms/{realm}/roles/{roleName}',
            Method::DELETE,
            [
                'realm' => 'test-realm',
                'roleName' => $deletedRoleName,
            ],
        );

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command);

        $roles = new Roles(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'test-realm',
        );

        $roles->delete($deletedRoleName, realm: 'test-realm');
    }

    public function testUpdateRole(): void
    {
        $updatedRole = new Role(name: 'updated-role');
        $updatedRoleName = $updatedRole->getName();

        static::assertIsString($updatedRoleName);

        $command = new Command(
            '/admin/realms/{realm}/roles/{roleName}',
            Method::PUT,
            [
                'realm' => 'test-realm',
                'roleName' => $updatedRoleName,
            ],
            $updatedRole,
        );

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command);

        $roles = new Roles(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'test-realm',
        );

        $roles->update($updatedRole, realm: 'test-realm');
    }

    public function testGetCompositesForClient(): void
    {
        $query = new Query(
            '/admin/realms/{realm}/roles-by-id/{role-id}/composites/clients/{clientUuid}',
            RoleCollection::class,
            [
                'realm' => 'test-realm',
                'role-id' => 'test-role-id',
                'clientUuid' => 'test-client-uuid',
            ],
        );

        $composites = new RoleCollection([
            new Role(id: 'composite-role-1'),
        ]);

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($composites);

        $roles = new Roles(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
            'test-realm',
        );

        static::assertSame(
            $composites,
            $roles->getCompositesForClient('test-role-id', 'test-client-uuid', realm: 'test-realm'),
        );
    }

    public function testAddComposite(): void
    {
        $composites = new RoleCollection([
            new Role(id: 'composite-role-1'),
        ]);

        $command = new Command(
            '/admin/realms/{realm}/roles-by-id/{role-id}/composites',
            Method::POST,
            [
                'realm' => 'test-realm',
                'role-id' => 'test-role-id',
            ],
            $composites,
        );

        $response = $this->createMock(ResponseInterface::class);

        $commandExecutor = $this->createMock(CommandExecutor::class);
        $commandExecutor->expects(static::once())
            ->method('executeCommand')
            ->with($command)
            ->willReturn($response);

        $roles = new Roles(
            $commandExecutor,
            $this->createMock(QueryExecutor::class),
            'test-realm',
        );

        static::assertSame(
            $response,
            $roles->addComposite('test-role-id', $composites, realm: 'test-realm'),
        );
    }

    public function testGetCompositesById(): void
    {
        $query = new Query(
            '/admin/realms/{realm}/roles-by-id/{role-id}/composites',
            RoleCollection::class,
            [
                'realm' => 'test-realm',
                'role-id' => 'test-role-id',
            ],
        );

        $result = new RoleCollection([new Role(name: 'composite-role')]);

        $queryExecutor = $this->createMock(QueryExecutor::class);
        $queryExecutor->expects(static::once())
            ->method('executeQuery')
            ->with($query)
            ->willReturn($result);

        $roles = new Roles(
            $this->createMock(CommandExecutor::class),
            $queryExecutor,
            'default-realm',
        );

        static::assertSame(
            $result,
            $roles->getCompositesById('test-role-id', 'test-realm'),
        );
    }
}
