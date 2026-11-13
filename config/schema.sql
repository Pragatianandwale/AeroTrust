-- AeroTrust Database Schema (PostgreSQL)

CREATE TABLE IF NOT EXISTS users (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    name VARCHAR(255) NOT NULL,
    mobile VARCHAR(10) UNIQUE NOT NULL,
    email VARCHAR(255),
    pan_card VARCHAR(10),
    role VARCHAR(20) DEFAULT 'passenger',
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS audit_jobs (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES users(id),
    flight_number VARCHAR(10) NOT NULL,
    pnr VARCHAR(10) NOT NULL,
    travel_date DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'queued',
    current_stage VARCHAR(50),
    agent_a_vision JSONB,
    agent_a_audio JSONB,
    agent_b_fault JSONB,
    agent_c_settlement JSONB,
    live_flight_data JSONB,
    weather_data JSONB,
    created_at TIMESTAMP DEFAULT NOW(),
    completed_at TIMESTAMP
);

CREATE TABLE IF NOT EXISTS claims (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES users(id),
    audit_job_id UUID REFERENCES audit_jobs(id),
    flight_number VARCHAR(10),
    travel_date DATE,
    fault_party VARCHAR(20),
    delay_minutes INTEGER,
    amount DECIMAL(10,2),
    platform_fee DECIMAL(10,2),
    status VARCHAR(20) DEFAULT 'submitted',
    claim_letter_url TEXT,
    evidence_url TEXT,
    payment_receipt_url TEXT,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS payments (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    claim_id UUID REFERENCES claims(id),
    amount DECIMAL(10,2),
    platform_fee DECIMAL(10,2),
    net_amount DECIMAL(10,2),
    upi_reference VARCHAR(100),
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT NOW(),
    paid_at TIMESTAMP
);

CREATE TABLE IF NOT EXISTS audit_logs (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES users(id),
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id UUID,
    ip_address VARCHAR(45),
    user_agent TEXT,
    extra_data JSONB,
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS api_keys (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    name VARCHAR(100) NOT NULL,
    key_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT NOW(),
    rotated_at TIMESTAMP
);