<?php
// Business-logic helpers used by several pages.
function expire_old_subscriptions(): void { q("UPDATE subscriptions SET status='expired' WHERE status='active' AND end_date < CURDATE()"); }

function active_subscription(int $member_id) {
    return fetch_one("SELECT s.*, p.plan_name, p.price FROM subscriptions s JOIN membership_plans p USING(plan_id)
                      WHERE s.member_id=? AND s.status='active' AND s.end_date>=CURDATE() ORDER BY s.end_date DESC LIMIT 1", [$member_id]);
}

// Creates users + members rows atomically. Returns member_id.
function create_member(array $d): int {
    $pdo = db(); $pdo->beginTransaction();
    try {
        q('INSERT INTO users (role_id,full_name,email,phone,password_hash) VALUES (2,?,?,?,?)',
          [$d['name'], $d['email'], $d['phone'], password_hash($d['password'], PASSWORD_DEFAULT)]);
        $uid = (int)$pdo->lastInsertId();
        q('INSERT INTO members (user_id,trainer_id,gender,date_of_birth,address,emergency_contact,join_date) VALUES (?,?,?,?,?,?,CURDATE())',
          [$uid, $d['trainer_id'] ?: null, $d['gender'], $d['dob'] ?: null, $d['address'], $d['emergency']]);
        $mid = (int)$pdo->lastInsertId();
        $pdo->commit();
        return $mid;
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
}

// Subscribe a member to a plan + record payment atomically.
function subscribe_member(int $member_id, int $plan_id, int $method_id, ?string $ref, ?int $received_by): void {
    $plan = fetch_one('SELECT * FROM membership_plans WHERE plan_id=?', [$plan_id]);
    $cur = active_subscription($member_id);
    $start = $cur ? date('Y-m-d', strtotime($cur['end_date'] . ' +1 day')) : date('Y-m-d');   // renew after current
    $end = date('Y-m-d', strtotime($start . ' +' . ((int)$plan['duration_days'] - 1) . ' days'));
    $pdo = db(); $pdo->beginTransaction();
    try {
        q('INSERT INTO subscriptions (member_id,plan_id,start_date,end_date) VALUES (?,?,?,?)', [$member_id, $plan_id, $start, $end]);
        $sid = (int)$pdo->lastInsertId();
        q('INSERT INTO payments (subscription_id,method_id,received_by,amount,transaction_ref) VALUES (?,?,?,?,?)',
          [$sid, $method_id, $received_by, $plan['price'], $ref ?: null]);
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
}
