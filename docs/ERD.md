# ERD Jodohin

Sumber: PRD bagian "Model data" dan AGENTS.md §7b. Tabel bawaan Laravel (sessions, cache, jobs,
password_reset_tokens) dan `personal_access_tokens` (Sanctum, relasi polymorphic ke users) tidak digambar.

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
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin | member"
        timestamp banned_at "nullable"
        string ban_reason "nullable"
    }
    profiles {
        bigint id PK
        bigint user_id FK,UK "cascade"
        date birth_date
        enum gender "male | female"
        string bio "max 300, nullable"
        string photo "nullable = belum boleh swipe"
        bigint campus_id FK "nullable, nullOnDelete"
        bigint relationship_goal_id FK "nullable, nullOnDelete"
        decimal lat "10,7 hidden"
        decimal lng "10,7 hidden"
        enum pref_gender "male | female | all"
        tinyint pref_age_min "18"
        tinyint pref_age_max "30"
        smallint max_distance "km, 30"
    }
    interests {
        bigint id PK
        string name UK
    }
    interest_profile {
        bigint profile_id FK "cascade"
        bigint interest_id FK "restrict"
    }
    relationship_goals {
        bigint id PK
        string name
    }
    campuses {
        bigint id PK
        string name
        string city
        decimal lat "10,7"
        decimal lng "10,7"
    }
    places {
        bigint id PK
        bigint campus_id FK "restrict"
        string name
        string address
        enum category "kafe | perpustakaan | taman"
    }
    swipes {
        bigint id PK
        bigint swiper_id FK "cascade"
        bigint target_id FK "cascade"
        enum type "like | pass"
    }
    matches {
        bigint id PK
        bigint user_one_id FK "cascade"
        bigint user_two_id FK "cascade"
        int message_count "default 0"
        timestamp unmatched_at "nullable"
    }
    messages {
        bigint id PK
        bigint match_id FK "cascade"
        bigint sender_id FK "cascade"
        text body "1-1000"
        timestamp read_at "nullable"
    }
    meetups {
        bigint id PK
        bigint match_id FK "cascade"
        bigint inviter_id FK "cascade"
        bigint place_id FK "restrict"
        datetime scheduled_at "masa depan"
        enum status "pending | accepted | declined | cancelled"
    }
    reports {
        bigint id PK
        bigint reporter_id FK "cascade"
        bigint reported_id FK "cascade"
        string reason
        text note "nullable"
        enum status "baru | selesai | diabaikan"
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
