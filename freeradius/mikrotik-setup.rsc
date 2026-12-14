# ==============================================================================
# Script Integrasi MikroTik RouterOS -> NusaLink FreeRADIUS & Billing
# Ganti <IP_SERVER_RADIUS> dengan IP server/PC yang menjalankan FreeRADIUS.
# ==============================================================================

/ip pool
add name=pool-pppoe-jkt ranges=100.64.1.10-100.64.1.250
add name=pool-pppoe-biz ranges=103.144.22.10-103.144.22.100
add name=pool-hotspot ranges=172.16.10.10-172.16.10.250
add name=isolir-pool ranges=10.254.0.10-10.254.0.250

/radius
add service=ppp,hotspot address=<IP_SERVER_RADIUS> secret="NusaLinkRadiusSecret2026" authentication-port=1812 accounting-port=1813 timeout=3000ms

/radius incoming
set accept=yes port=3799

/ppp aaa
set use-radius=yes accounting=yes interim-update=5m

/ip hotspot profile
set [find default=yes] use-radius=yes radius-accounting=yes radius-interim-update=5m

# Redirect HTTP & Blokir trafik internet bagi pelanggan di address-list ISOLIR
/ip firewall nat
add chain=dstnat src-address-list=ISOLIR protocol=tcp dst-port=80 action=redirect to-ports=8080 comment="Redirect HTTP pelanggan ISOLIR"
/ip firewall filter
add chain=forward src-address-list=ISOLIR protocol=udp dst-port=53 action=accept comment="Allow DNS untuk ISOLIR"
add chain=forward src-address-list=ISOLIR action=drop comment="Blokir akses internet pelanggan ISOLIR"
