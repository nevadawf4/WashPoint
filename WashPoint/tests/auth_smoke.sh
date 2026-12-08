#!/bin/bash
# Uji otomatis US-01 (login multi role) & US-03 (register).
# Pakai:  1) import database/schema.sql   2) cd public && php -S localhost:8000 index.php
#         (atau Apache/XAMPP: buka lewat http://localhost/WashPoint/public)
#         3) bash tests/auth_smoke.sh [http://localhost:8000]
# Opsional cek langsung ke DB:  MYSQL_CMD="mysql -uroot laundry_db" bash tests/auth_smoke.sh
BASE=${1:-http://localhost:8000}      # contoh XAMPP: http://localhost/WashPoint/public
ORIGIN=$(echo "$BASE" | sed -E 's#^(https?://[^/]+).*#\1#')
T=$(mktemp -d); trap 'rm -rf "$T"' EXIT
PASS=0; FAIL=0
RAND=$(printf '%06d' $((RANDOM * 30 % 1000000)))
EMAIL="uji$RAND@example.com"; PHONE="08123$RAND"; PHONE_ALT="+62 8123 $RAND"; PASSW="rahasia123"

ok()   { PASS=$((PASS+1)); echo "  PASS  $1"; }
bad()  { FAIL=$((FAIL+1)); echo "  FAIL  $1"; }
has()  { if grep -qF -- "$3" <<<"$2"; then ok "$1"; else bad "$1  (tidak ditemukan: $3)"; fi; }
hasnt(){ if grep -qF -- "$3" <<<"$2"; then bad "$1  (seharusnya tidak ada: $3)"; else ok "$1"; fi; }
eq()   { if [ "$2" = "$3" ]; then ok "$1"; else bad "$1  (dapat '$2', harapan '$3')"; fi; }

get()  { curl -s -b "$1" -c "$1" "$BASE/$2"; }                      # get JAR path
code() { curl -s -o /dev/null -w '%{http_code}' -b "$1" -c "$1" "$BASE/$2"; }
token(){ get "$1" "$2" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
# post JAR PATH key=value ...   (token CSRF diambil otomatis dari form di PATH; set NOCSRF=1 untuk melewatkannya)
post() {
  local jar=$1 path=$2; shift 2; local a=()
  [ -z "$NOCSRF" ] && a+=(--data-urlencode "_csrf=$(token "$jar" "$path")")
  for kv in "$@"; do a+=(--data-urlencode "$kv"); done
  curl -s -o "$T/body" -D "$T/head" -b "$jar" -c "$jar" "${a[@]}" "$BASE/$path"
}
loc()  { grep -i '^location:' "$T/head" | tr -d '\r' | sed 's/^[Ll]ocation: *//'; }
follow(){ curl -s -b "$1" -c "$1" "$ORIGIN$(loc)"; }                  # ikuti redirect terakhir

echo "== Halaman form"
J=$T/j0
has "form login punya field identifier"  "$(get $J auth/login)" 'name="identifier"'
has "form login punya checkbox remember"  "$(get $J auth/login)" 'name="remember"'
R=$(get $J auth/register)
for f in nama phone email password password_confirm terms; do has "form register punya field $f" "$R" "name=\"$f\""; done

echo "== US-03 Register"
J=$T/reg
NOCSRF=1 post $J auth/register "nama=X" "email=a@b.co"; has "tanpa token CSRF ditolak" "$(follow $J)" "kedaluwarsa"
post $J auth/register "nama=" "phone=123" "email=bukan-email" "password=pendek" "password_confirm=x"
P=$(follow $J)
has "error nama kosong"        "$P" "Nama lengkap wajib diisi"
has "error nomor HP tidak valid" "$P" "nomor WhatsApp yang valid"
has "error format email"       "$P" "Format email tidak valid"
has "error password pendek"    "$P" "Password minimal 8"
has "error ToS belum dicentang" "$P" "Terms of Service"
post $J auth/register "nama=Budi Santoso" "phone=$PHONE" "email=$EMAIL" "password=$PASSW" "password_confirm=beda12345" "terms=1"
P=$(follow $J)
has "error konfirmasi password" "$P" "Konfirmasi password tidak sama"
has "input lama dipertahankan"  "$P" 'value="Budi Santoso"'
hasnt "password TIDAK dikembalikan ke form" "$P" "$PASSW"
post $J auth/register "nama=Budi Santoso" "phone=$PHONE" "email=$EMAIL" "password=$PASSW" "password_confirm=$PASSW" "terms=1" "role=admin"
eq "register sukses -> redirect ke login" "$(loc | sed 's#.*/##')" "login"
has "pesan sukses"  "$(follow $J)" "Pendaftaran berhasil"
post $J auth/register "nama=Dobel" "phone=0899$RAND" "email=${EMAIL^^}" "password=$PASSW" "password_confirm=$PASSW" "terms=1"
has "email duplikat (beda huruf besar) ditolak" "$(follow $J)" "Email sudah terdaftar"
post $J auth/register "nama=Dobel" "phone=$PHONE_ALT" "email=lain$RAND@example.com" "password=$PASSW" "password_confirm=$PASSW" "terms=1"
has "nomor HP duplikat (beda format) ditolak" "$(follow $J)" "Nomor WhatsApp sudah terdaftar"
if [ -n "$MYSQL_CMD" ]; then
  ROW=$($MYSQL_CMD -N -e "SELECT role, phone, LEFT(password,4), terms_accepted_at IS NOT NULL FROM users WHERE email='$EMAIL'")
  eq "DB: role dipaksa pelanggan (role=admin dari form diabaikan), HP baku 62.., password di-hash bcrypt, ToS tercatat" \
     "$ROW" "$(printf 'pelanggan\t62%s\t$2y$\t1' "${PHONE#0}")"
fi

echo "== US-01 Login multi role"
J=$T/c1
post $J auth/login "identifier=$EMAIL" "password=salah"
has "password salah -> pesan generik" "$(follow $J)" "salah"
post $J auth/login "identifier=tidak.ada@example.com" "password=$PASSW"
has "user tidak ada -> pesan yang sama" "$(follow $J)" "Nomor/email atau password salah"
post $J auth/login "identifier=$EMAIL" "password=$PASSW"
eq "pelanggan login via EMAIL -> /customer" "$(loc | sed 's#.*/##')" "customer"
has "dashboard pelanggan bisa dibuka" "$(get $J customer)" "Pesanan Saya"
eq "pelanggan buka /admin -> dilempar ke /customer" "$(curl -s -o /dev/null -w '%{redirect_url}' -b $J "$BASE/admin" | sed 's#.*/##')" "customer"
eq "sudah login buka /auth/login -> redirect" "$(curl -s -o /dev/null -w '%{http_code}' -b $J "$BASE/auth/login")" "302"
get $J auth/logout >/dev/null
eq "setelah logout /customer -> 302 ke login" "$(curl -s -o /dev/null -w '%{redirect_url}' -b $J "$BASE/customer" | sed 's#.*/##')" "login"

J=$T/c2
post $J auth/login "identifier=$PHONE_ALT" "password=$PASSW"
eq "pelanggan login via NOMOR HP (format +62 ..) -> /customer" "$(loc | sed 's#.*/##')" "customer"

J=$T/adm
post $J auth/login "identifier=admin@laundry.test" "password=password"
eq "admin login -> /admin" "$(loc | sed 's#.*/##')" "admin"
has "dashboard admin bisa dibuka" "$(get $J admin)" "Kelola Pesanan"
eq "admin buka /customer -> dilempar ke /admin" "$(curl -s -o /dev/null -w '%{redirect_url}' -b $J "$BASE/customer" | sed 's#.*/##')" "admin"
eq "anonim buka /admin -> /auth/login" "$(curl -s -o /dev/null -w '%{redirect_url}' "$BASE/admin" | sed 's#.*/##')" "login"

echo "== Pembatasan percobaan login (5x gagal)"
J=$T/thr
for i in 1 2 3 4 5; do post $J auth/login "identifier=$EMAIL" "password=salah$i"; done
post $J auth/login "identifier=$EMAIL" "password=$PASSW"
has "percobaan ke-6 dikunci walau password benar" "$(follow $J)" "Terlalu banyak percobaan"

echo "== Ingat perangkat ini (remember me)"
E2="ingat$RAND@example.com"; P2="08124$RAND"
J=$T/r0; post $J auth/register "nama=Ingat Aku" "phone=$P2" "email=$E2" "password=$PASSW" "password_confirm=$PASSW" "terms=1"
post $J auth/login "identifier=$E2" "password=$PASSW" "remember=1"
C1=$(grep wp_remember $J | awk '{print $7}')
if [ -n "$C1" ]; then ok "cookie wp_remember diterbitkan"; else bad "cookie wp_remember tidak ada"; fi
grep -q '#HttpOnly_.*wp_remember' $J && ok "cookie remember berflag HttpOnly" || bad "cookie remember tidak HttpOnly"
J=$T/r1   # perangkat 'baru': tanpa sesi, hanya cookie remember
has "sesi baru + cookie remember -> otomatis login" "$(curl -s -b "wp_remember=$C1" -c $J "$BASE/customer")" "Pesanan Saya"
C2=$(grep wp_remember $J | awk '{print $7}')
if [ -n "$C2" ] && [ "$C1" != "$C2" ]; then ok "token diputar (rotasi) setelah dipakai"; else bad "token tidak berotasi"; fi
J=$T/r2
eq "token lama tidak bisa dipakai ulang (replay)" "$(curl -s -o /dev/null -w '%{redirect_url}' -b "wp_remember=$C1" -c $J "$BASE/customer" | sed 's#.*/##')" "login"
get $T/r1 auth/logout >/dev/null
eq "setelah logout, token remember tidak berlaku" "$(curl -s -o /dev/null -w '%{redirect_url}' -b "wp_remember=$C2" "$BASE/customer" | sed 's#.*/##')" "login"
J=$T/r3
post $J auth/login "identifier=$E2" "password=$PASSW"
if grep -q wp_remember $J; then bad "tanpa centang remember tidak boleh ada cookie"; else ok "tanpa centang remember -> tidak ada cookie"; fi

echo "== Router"
eq "URL tak dikenal -> 404" "$(code $T/x auth/__construct)" "404"

echo; echo "Hasil: $PASS lulus, $FAIL gagal"; [ "$FAIL" -eq 0 ]
