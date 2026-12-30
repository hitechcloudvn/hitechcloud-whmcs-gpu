<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Cloud GPU for WHMCS"></p>

# HiTechCloud Cloud GPU for WHMCS: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Cloud GPU from HiTechCloud as a WHMCS product: order, renewal and customer controls.

Download: [PowerPoint](hitechcloud-whmcs-gpu-en.pptx) · [PDF](hitechcloud-whmcs-gpu-en.pdf)

## GPU capacity in your own price list

| Before | With this project |
| --- | --- |
| Staff order the GPU by hand after the customer pays | CreateAccount places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry pays the same invoice and never orders twice |
| Customers open a ticket to restart a GPU machine | Start, stop, reboot and firewall rules on the service page |

## What the WHMCS module does

<img src="images/features-en.png" alt="Order on payment; Power and sync; Firewall rules; Renewal and upgrade; Suspend with power off; Admin service tab">

## From paid invoice to a running GPU

<img src="images/flow-en.png" alt="Customer pays → Module orders → Invoice settled → GPU delivered">

## What the zip contains and needs

| Part | What it does |
| --- | --- |
| hitechcloud_gpu.php | WHMCS functions: create, suspend, renew, terminate, change package, client and admin areas |
| lib/GpuGroup.php | Actions, product keywords and service overview of this group |
| templates/clientarea.tpl | Service page the customer sees |
| hitechcloud-whmcs-core | Required addon: credentials, HTTP client on the official PHP SDK, import, daily sync |

## Install on WHMCS

1. Install and configure hitechcloud-whmcs-core
2. Unzip this module into the WHMCS root
3. Import products of this group in Addons, HiTechCloud Reseller
4. Check price and description, then unhide the products

```bash
unzip hitechcloud-whmcs-gpu-<version>.zip \
  -d /path/to/whmcs

# Addons > HiTechCloud Reseller > Import
#   module: hitechcloud_gpu
# optional: System Settings > Servers
#   type: hitechcloud_gpu
#   hostname: ote.hitechcloud.vn (test)
#   password: your API token
```

## Check these before you sell

- **Core addon required.** The module does not run without hitechcloud-whmcs-core: WHMCS 8.x, PHP 8.1 to 8.4
- **Terminate is a request.** Cancellation is sent for end of period or immediately; it is reported as a request, not as a finished deletion
- **Test on OTE first.** The automated tests use WHMCS stand-ins and a mocked API. OTE simulates writes, nothing is provisioned or billed
- **Power off is optional.** With On suspend = local the machine keeps running and billing; choose poweroff to stop it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-whmcs-gpu-en.pdf)
