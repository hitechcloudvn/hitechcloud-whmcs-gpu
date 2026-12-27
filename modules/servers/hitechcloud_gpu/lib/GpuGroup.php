<?php

declare(strict_types=1);

namespace HiTechCloud\Reseller\Group;

use HiTechCloud\Reseller\Action;
use HiTechCloud\Reseller\ActionResult;
use HiTechCloud\Reseller\ApiClient;
use HiTechCloud\Reseller\ServiceGroup;
use HiTechCloud\Reseller\ServiceMethods;

/**
 * GPU Instance, NVIDIA B300 / DGX B200 / DGX H100 / DGX Spark, GPU Clusters. Three upstream
 * families: Cloud GPU (PUT /vms/start|stop|reboot), HiTechCloud AI Factory (single instance
 * restart/sync) and Shadeform (power verbs).
 */
final class GpuGroup extends ServiceGroup
{
    public function slug(): string
    {
        return 'gpu';
    }

    public function title(): array
    {
        return self::t('Cloud GPU NVIDIA', 'NVIDIA Cloud GPU');
    }

    public function categoryKeywords(): array
    {
        return ['gpu', 'nvidia', 'dgx', 'ai factory'];
    }

    public function actions(): array
    {
        return [
            new Action('start', self::t('Bật máy', 'Start'), [['PUT /service/@id/vms/start'], ['POST /service/@id/shadeform/power']], self::verb('start', 'start')),
            new Action('stop', self::t('Tắt máy', 'Stop'), [['PUT /service/@id/vms/stop'], ['POST /service/@id/shadeform/power']], self::verb('stop', 'stop'), true, true),
            new Action('reboot', self::t('Khởi động lại', 'Reboot'), [['PUT /service/@id/vms/reboot'], ['POST /service/@id/shadeform/power'], ['POST /service/@id/instance/restart']], self::verb('reboot', 'restart'), true, true),
            new Action('sync', self::t('Đồng bộ tài nguyên', 'Sync resource'), [['POST /service/@id/instance/sync']], self::simple('POST', '/service/@id/instance/sync', [], 'sync requested')),
            new Action('firewall_add', self::t('Thêm luật tường lửa', 'Add firewall rule'), [['POST /service/@id/vms/firewall']],
                static function (ApiClient $api, int $id, array $in): ActionResult {
                    $rule = array_filter([
                        'direction' => (string) ($in['direction'] ?? 'in'),
                        'protocol' => (string) ($in['protocol'] ?? 'tcp'),
                        'port' => (string) $in['port'],
                        'source' => (string) ($in['source'] ?? ''),
                        'action' => 'accept',
                    ], static fn ($v): bool => $v !== '');
                    $api->post('/service/' . $id . '/vms/firewall', $rule);

                    return ActionResult::ok('firewall rule added');
                }, true, false, [
                    Action::input('port', self::t('Cổng', 'Port')),
                    Action::input('protocol', self::t('Giao thức (tcp/udp)', 'Protocol (tcp/udp)'), 'text', false),
                    Action::input('source', self::t('Nguồn (CIDR)', 'Source (CIDR)'), 'text', false),
                ]),
        ];
    }

    public function overview(ApiClient $api, int $serviceId, ServiceMethods $methods): array
    {
        $data = parent::overview($api, $serviceId, $methods);
        if ($methods->has('GET', '/service/@id/instance')) {
            $data['instance'] = $api->get('/service/' . $serviceId . '/instance');
        }
        if ($methods->has('GET', '/service/@id/vms/firewall')) {
            $data['firewall'] = $api->get('/service/' . $serviceId . '/vms/firewall');
        }
        if ($methods->has('GET', '/service/@id/shadeform/status')) {
            $data['status'] = $api->get('/service/' . $serviceId . '/shadeform/status');
        }

        return $data;
    }

    public function suspendRemote(ApiClient $api, int $serviceId, ServiceMethods $methods): ?string
    {
        $stop = $this->action('stop');
        if ($stop === null || !$stop->availableOn($methods)) {
            return null;
        }

        return $stop->run($api, $serviceId, [], $methods)->ok ? 'upstream GPU instance stopped' : null;
    }

    public function unsuspendRemote(ApiClient $api, int $serviceId, ServiceMethods $methods): ?string
    {
        $start = $this->action('start');
        if ($start === null || !$start->availableOn($methods)) {
            return null;
        }

        return $start->run($api, $serviceId, [], $methods)->ok ? 'upstream GPU instance started' : null;
    }

    private static function verb(string $cloudGpu, string $instance): callable
    {
        return static function (ApiClient $api, int $id, array $in, ServiceMethods $m) use ($cloudGpu, $instance): ActionResult {
            if ($m->has('PUT', '/service/@id/vms/' . $cloudGpu)) {
                $api->put('/service/' . $id . '/vms/' . $cloudGpu);
            } elseif ($m->has('POST', '/service/@id/shadeform/power')) {
                $api->post('/service/' . $id . '/shadeform/power', ['action' => $cloudGpu]);
            } elseif ($instance === 'restart' && $m->has('POST', '/service/@id/instance/restart')) {
                $api->post('/service/' . $id . '/instance/restart');
            } else {
                return ActionResult::fail('this GPU service does not support ' . $cloudGpu);
            }

            return ActionResult::ok($cloudGpu . ' requested');
        };
    }
}
