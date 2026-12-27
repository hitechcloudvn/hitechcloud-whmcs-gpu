<?php

/**
 * HiTechCloud Cloud GPU — WHMCS provisioning module (hitechcloud_gpu).
 *
 * Resells HiTechCloud Cloud GPU through the User API. Requires the core addon
 * (modules/addons/hitechcloud, repository hitechcloud-whmcs-core): it holds the API client,
 * the encrypted token, logging, product import and the daily sync.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

const HITECHCLOUD_GPU_CORE_MISSING = 'HiTechCloud core addon is not installed: install hitechcloud-whmcs-core into modules/addons/hitechcloud first.';

function hitechcloud_gpu_core(): ?\HiTechCloud\Reseller\Whmcs\ServerModule
{
    static $module = null;
    if ($module === null) {
        $bootstrap = (defined('ROOTDIR') ? ROOTDIR : dirname(__DIR__, 3)) . '/modules/addons/hitechcloud/bootstrap.php';
        if (!is_file($bootstrap)) {
            return null;
        }
        require_once $bootstrap;
        require_once __DIR__ . '/lib/GpuGroup.php';
        $module = hitechcloud_reseller_server_module(new \HiTechCloud\Reseller\Group\GpuGroup());
    }

    return $module;
}

/** @return array<string, mixed> */
function hitechcloud_gpu_MetaData(): array
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->metaData() : ['DisplayName' => 'HiTechCloud Cloud GPU (core missing)', 'APIVersion' => '1.1', 'RequiresServer' => false];
}

/** @return array<string, array<string, mixed>> */
function hitechcloud_gpu_ConfigOptions(): array
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->configOptions() : ['Core' => ['Type' => 'text', 'Description' => HITECHCLOUD_GPU_CORE_MISSING]];
}

/**
 * @param array<string, mixed> $params
 * @return array<int|string, string>
 */
function hitechcloud_gpu_ProductLoader(array $params): array
{
    $m = hitechcloud_gpu_core();
    if ($m === null) {
        throw new \RuntimeException(HITECHCLOUD_GPU_CORE_MISSING);
    }

    return $m->productLoader($params);
}

/**
 * @param array<string, mixed> $params
 * @return array{success: bool, error?: string}
 */
function hitechcloud_gpu_TestConnection(array $params): array
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->testConnection($params) : ['success' => false, 'error' => HITECHCLOUD_GPU_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_CreateAccount(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->create($params) : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_SuspendAccount(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->suspend($params) : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_UnsuspendAccount(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->unsuspend($params) : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_TerminateAccount(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->terminate($params) : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_ChangePackage(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->changePackage($params) : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_Renew(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->renew($params) : HITECHCLOUD_GPU_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, string>
 */
function hitechcloud_gpu_AdminServicesTabFields(array $params): array
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->adminServicesTabFields($params) : ['HiTechCloud' => HITECHCLOUD_GPU_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_AdminServicesTabFieldsSave(array $params): void
{
    $m = hitechcloud_gpu_core();
    if ($m !== null) {
        $m->adminServicesTabFieldsSave($params);
    }
}

/** @return array<string, string> */
function hitechcloud_gpu_AdminCustomButtonArray(): array
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->adminButtons() : [];
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_syncnow(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->syncNow($params) : HITECHCLOUD_GPU_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, mixed>
 */
function hitechcloud_gpu_ClientArea(array $params): array
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->clientArea($params) : ['templatefile' => 'templates/clientarea', 'vars' => ['hc_error' => HITECHCLOUD_GPU_CORE_MISSING, 'hc_actions' => [], 'hc_sections' => [], 'hc_result' => null]];
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_action_start(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->runAction($params, 'start')->whmcs() : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_action_stop(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->runAction($params, 'stop')->whmcs() : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_action_reboot(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->runAction($params, 'reboot')->whmcs() : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_action_sync(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->runAction($params, 'sync')->whmcs() : HITECHCLOUD_GPU_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_gpu_action_firewall_add(array $params): string
{
    $m = hitechcloud_gpu_core();

    return $m !== null ? $m->runAction($params, 'firewall_add')->whmcs() : HITECHCLOUD_GPU_CORE_MISSING;
}

