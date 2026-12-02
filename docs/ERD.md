# ERD Jodohin

Sumber: PRD bagian "Model data" dan AGENTS.md §7b. Tabel bawaan Laravel (sessions, cache, jobs,
password_reset_tokens) dan `personal_access_tokens` (Sanctum, relasi polymorphic ke users) tidak digambar.
Semua tabel kecuali `interest_profile` juga punya `created_at` dan `updated_at` (`$table->timestamps()`),
tidak digambar supaya diagram ringkas. Semua `bigint` id dan FK bertipe unsigned.

```mermaid
erDiagram
    users ||--|| profiles : "hasOne"
    campuses ||--o{ profiles : "kampus"
    relationship_goals ||--o{ profiles : "tujuan"
    profiles }o--o{ interests : "interest_profile"
    campuses ||--o{ places : "punya tempat"

    users ||--o{ swipes : "swiper_id"
    users ||--o{ swipes : "target_id"
    users ||--o{ matches : "user_one_id (id kecil)"
    users ||--o{ matches : "user_two_id (id besar)"
    matches ||--o{ messages : "isi chat"
    users ||--o{ messages : "sender_id"
    matches ||--o{ meetups : "ajakan"
    users ||--o{ meetups : "inviter_id"
    places ||--o{ meetups : "lokasi"

    users ||--o{ reports : "reporter_id"
    users ||--o{ reports : "reported_id"
    users ||--o{ blocks : "blocker_id"
    users ||--o{ blocks : "blocked_id"

    users {
        bigint id PK "unsigned, auto increment"
        varchar(255) name
        varchar(255) email UK
        timestamp email_verified_at "nullable"
        varchar(255) password "bcrypt hash"
        enum role "admin | member, default member"
        timestamp banned_at "nullable"
        varchar(50) ban_reason "nullable"
        varchar(100) remember_token "nullable"
    }
    profiles {
        bigint id PK
        bigint user_id FK,UK "cascade"
        date birth_date
        enum gender "male | female"
        varchar(300) bio "nullable"
        varchar(255) photo "nullable = belum boleh swipe"
        bigint campus_id FK "nullable, nullOnDelete"
        bigint relationship_goal_id FK "nullable, nullOnDelete"
        decimal lat "(10,7) nullable, hidden"
        decimal lng "(10,7) nullable, hidden"
        enum pref_gender "male | female | all, default all"
        tinyint pref_age_min "unsigned, default 18"
        tinyint pref_age_max "unsigned, default 30"
        smallint max_distance "unsigned, km, default 30"
    }
    interests {
        bigint id PK
        varchar(50) name UK
    }
    interest_profile {
        bigint profile_id PK,FK "cascade"
        bigint interest_id PK,FK "restrict"
    }
    relationship_goals {
        bigint id PK
        varchar(50) name
    }
    campuses {
        bigint id PK
        varchar(150) name
        varchar(50) city
        decimal lat "(10,7)"
        decimal lng "(10,7)"
    }
    places {
        bigint id PK
        bigint campus_id FK "cascadeOnUpdate, restrictOnDelete"
        varchar(150) name
        varchar(255) address
        enum category "Cafet | Lab | Perpustakaan | Grha Samapta"
    }
    swipes {
        bigint id PK
        bigint swiper_id FK "cascade"
        bigint target_id FK "cascade"
        enum type "like | pass"
    }
    matches {
        bigint id PK
        bigint user_one_id FK "cascade, id kecil"
        bigint user_two_id FK "cascade, id besar"
        int message_count "unsigned, default 0"
        timestamp unmatched_at "nullable"
    }
    messages {
        bigint id PK
        bigint match_id FK "cascade"
        bigint sender_id FK "cascade"
        text body "1-1000, dicek Form Request"
        timestamp read_at "nullable"
    }
    meetups {
        bigint id PK
        bigint match_id FK "cascade"
        bigint inviter_id FK "cascade"
        bigint place_id FK "restrict"
        datetime scheduled_at "harus masa depan"
        enum status "pending | accepted | declined | cancelled, default pending"
    }
    reports {
        bigint id PK
        bigint reporter_id FK "cascade"
        bigint reported_id FK "cascade"
        varchar(50) reason
        text note "nullable"
        enum status "baru | selesai | diabaikan, default baru"
    }
    blocks {
        bigint id PK
        bigint blocker_id FK "cascade"
        bigint blocked_id FK "cascade"
    }
```

## Unique key dan index (wajib)

| Tabel | Unique / index | Fungsi |
|---|---|---|
| `profiles` | unique `user_id` | satu user satu profil |
| `interests` | unique `name` | minat tidak dobel |
| `interest_profile` | primary (`profile_id`, `interest_id`) | minat yang sama tidak dipilih dua kali |
| `swipes` | unique (`swiper_id`, `target_id`) + index (`target_id`, `type`) | swipe sekali; cek cepat "apakah dia like aku" |
| `matches` | unique (`user_one_id`, `user_two_id`) | pasangan tidak dobel (id kecil selalu di `user_one_id`) |
| `blocks` | unique (`blocker_id`, `blocked_id`) | blokir sekali |

## Urutan migrasi (FK yang dirujuk dibuat lebih dulu)

users → campuses → relationship_goals → interests → places → profiles → interest_profile →
swipes → matches → messages → meetups → reports → blocks

## Pemilik tabel

- Anggota 1: users, profiles, interests, relationship_goals, campuses, places, interest_profile, reports
- Anggota 2: swipes, matches, blocks
- Anggota 3: messages, meetups
