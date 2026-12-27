<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CatalogPicker\Test\Integration\Fixture;

use Magento\Backend\Model\UrlInterface;
use Magento\Framework\Acl\Builder as AclBuilder;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\App\Request\PathInfo;
use Magento\Framework\App\Response\Http as HttpResponse;
use Magento\Framework\Authorization\RoleLocatorInterface;
use Magento\Framework\ObjectManagerInterface;
use Magento\TestFramework\Helper\Bootstrap;

/**
 * Asks the module's endpoints the way the windows in the browser do: AJAX, everything in the address
 *
 * For a class extending the platform's backend controller test case. The admin's secret keys are off, as that class has
 * them for its own requests.
 */
trait AsksAsTheWindows
{
    /**
     * GET an admin path and decode the JSON answer
     *
     * @param string $path as `backend/frontname/controller/action`, with the parameters in the path
     * @param int $status the status the answer must have
     * @return array<mixed>
     */
    private function read(string $path, int $status = 200): array
    {
        $this->newExchange()->setMethod(HttpRequest::METHOD_GET);
        $this->follow($path);

        return $this->answer($status);
    }

    /**
     * Decode the answer of the last request, which must have a status
     *
     * @param int $status
     * @return array<mixed>
     */
    private function answer(int $status): array
    {
        $body = (string) $this->httpResponse()->getBody();
        self::assertSame($status, $this->httpResponse()->getHttpResponseCode(), $body);
        $answer = json_decode($body, true);
        self::assertIsArray($answer, $body);

        return $answer;
    }

    /**
     * Leave the signed-in administrator's role nothing but the named access rules for the rest of the test
     *
     * The rule every administrator has stays: without it the platform refuses its own "page not found" as well, and an
     * address that does not exist could not be told from one that is closed. All other rules stand below that one and
     * are allowed with it, so they are denied after it.
     *
     * @param string $rules
     * @return void
     */
    private function allowOnly(string ...$rules): void
    {
        $roleId = $this->service(RoleLocatorInterface::class)->getAclRoleId();
        self::assertIsScalar($roleId, 'No administrator is signed in.');
        $acl = $this->service(AclBuilder::class)->getAcl();
        $everybodys = 'Magento_Backend::admin';
        $acl->allow((string) $roleId, $everybodys);
        $acl->deny((string) $roleId, array_filter(
            $acl->getResources(),
            static fn (mixed $rule): bool => $rule !== $everybodys
        ));
        foreach ($rules as $rule) {
            self::assertTrue($acl->hasResource($rule), $rule . ' is declared.');
            $acl->allow((string) $roleId, $rule);
        }
    }

    /**
     * Start a new request and a clean response
     *
     * @return HttpRequest
     */
    private function newExchange(): HttpRequest
    {
        $request = $this->getRequest();
        self::assertInstanceOf(HttpRequest::class, $request);
        $request->_resetState();
        $request->setQueryValue('isAjax', 'true');
        $response = $this->httpResponse();
        $response->clearHeaders();
        $response->setHttpResponseCode(200);
        $response->setBody('');
        $this->service(UrlInterface::class)->turnOffSecretKey();

        return $request;
    }

    /**
     * Dispatch an admin path, working its path out from the address as the platform does for an admin address
     *
     * @param string $path
     * @return void
     */
    private function follow(string $path): void
    {
        $request = $this->getRequest();
        self::assertInstanceOf(HttpRequest::class, $request);
        $request->setRequestUri($path);
        $request->setPathInfo($this->service(PathInfo::class)->getPathInfo(
            (string) $request->getRequestUri(),
            (string) $request->getBaseUrl()
        ));
        $this->dispatch($path);
    }

    /**
     * @return HttpResponse
     */
    private function httpResponse(): HttpResponse
    {
        $response = $this->getResponse();
        self::assertInstanceOf(HttpResponse::class, $response);

        return $response;
    }

    /**
     * Get a service of the shop from the container
     *
     * @template T of object
     * @param class-string<T> $type
     * @return T
     */
    private function service(string $type): object
    {
        $objectManager = Bootstrap::getObjectManager();
        self::assertInstanceOf(ObjectManagerInterface::class, $objectManager);
        $service = $objectManager->get($type);
        self::assertInstanceOf($type, $service);

        return $service;
    }
}
