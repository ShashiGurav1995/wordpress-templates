#!/usr/bin/env bash
# Guest checkout through the WooCommerce Store API (block checkout path).
B=http://localhost/sites/fableboard-motion/fableboard/wp-json/wc/store/v1
H=C:/Users/shash/AppData/Local/Temp/claude/5339e422fce16840/143517e5-e217-463a-84df-f88c5c8f2a13/scratchpad/fbh.txt
curl -s -D $H -o /dev/null --max-time 300 "$B/cart"
NONCE=$(grep -i '^nonce:' $H | awk '{print $2}' | tr -d '\r')
TOKEN=$(grep -i '^cart-token:' $H | awk '{print $2}' | tr -d '\r')
echo "nonce=${NONCE:0:8}.. token=${TOKEN:0:12}.."
api(){ curl -s --max-time 300 -H "Nonce: $NONCE" -H "Cart-Token: $TOKEN" -H "Content-Type: application/json" -X "$1" "$B$2" ${3:+-d "$3"}; }
# Moss & Myth ($38) + Night Market ($42) = $80 -> free shipping, 10% coupon.
api POST /cart/add-item '{"id":13,"quantity":1}' > /dev/null
api POST /cart/add-item '{"id":15,"quantity":1}' > /dev/null
api POST /cart/apply-coupon '{"code":"welcome10"}' | grep -o '"code":"[^"]*","message[^}]*' | head -1
api POST /cart/update-customer '{"billing_address":{"first_name":"Test","last_name":"Guest","address_1":"1 Test St","city":"Oakland","state":"CA","postcode":"94607","country":"US","email":"test-guest@example.com","phone":"5550100"},"shipping_address":{"first_name":"Test","last_name":"Guest","address_1":"1 Test St","city":"Oakland","state":"CA","postcode":"94607","country":"US"}}' > C:/Users/shash/AppData/Local/Temp/claude/5339e422fce16840/143517e5-e217-463a-84df-f88c5c8f2a13/scratchpad/fbcart.json
echo "rates offered:"; grep -o '"rate_id":"[^"]*","name":"[^"]*"[^{]*"price":"[0-9]*"[^{]*"selected":[a-z]*' C:/Users/shash/AppData/Local/Temp/claude/5339e422fce16840/143517e5-e217-463a-84df-f88c5c8f2a13/scratchpad/fbcart.json | sed 's/"description[^,]*,//; s/"delivery_time[^,]*,//' | cut -c1-160
grep -o '"totals":{"total_items":"[0-9]*"[^}]*' C:/Users/shash/AppData/Local/Temp/claude/5339e422fce16840/143517e5-e217-463a-84df-f88c5c8f2a13/scratchpad/fbcart.json | head -1 | grep -o '"total_items":"[0-9]*"\|"total_discount":"[0-9]*"\|"total_shipping":"[0-9]*"\|"total_price":"[0-9]*"' | tr '\n' ' '; echo
api POST /checkout '{"billing_address":{"first_name":"Test","last_name":"Guest","address_1":"1 Test St","city":"Oakland","state":"CA","postcode":"94607","country":"US","email":"test-guest@example.com","phone":"5550100"},"shipping_address":{"first_name":"Test","last_name":"Guest","address_1":"1 Test St","city":"Oakland","state":"CA","postcode":"94607","country":"US"},"payment_method":"cod"}' > C:/Users/shash/AppData/Local/Temp/claude/5339e422fce16840/143517e5-e217-463a-84df-f88c5c8f2a13/scratchpad/fbco.json
grep -o '"order_id":[0-9]*\|"status":"[a-z-]*"' C:/Users/shash/AppData/Local/Temp/claude/5339e422fce16840/143517e5-e217-463a-84df-f88c5c8f2a13/scratchpad/fbco.json | head -2 | tr '\n' ' '; grep -o '"message":"[^"]*"' C:/Users/shash/AppData/Local/Temp/claude/5339e422fce16840/143517e5-e217-463a-84df-f88c5c8f2a13/scratchpad/fbco.json | head -2; echo
