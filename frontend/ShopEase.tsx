import React, { useEffect, useState } from 'react';

export type UserRole = 'customer' | 'operator' | 'admin';

export interface AuthUser {
  id_user: number;
  nama: string;
  email: string;
  role: UserRole;
}

const DEMO_ACCOUNTS: Record<UserRole, { email: string; password: string; label: string }> = {
  customer: { email: 'customer@shopease.id', password: 'Password123!', label: 'Customer' },
  operator: { email: 'operator@shopease.id', password: 'Password123!', label: 'Operator' },
  admin: { email: 'admin@shopease.id', password: 'Password123!', label: 'Admin' },
};

export const ShopEaseAuth: React.FC<{ csrfToken: string }> = ({ csrfToken }) => {
  const [mode, setMode] = useState<'login' | 'register'>('login');
  const [user, setUser] = useState<AuthUser | null>(null);
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [remember, setRemember] = useState(false);

  const syncSession = async () => {
    try {
      const res = await fetch('/api/auth/session', { credentials: 'include' });
      if (!res.ok) {
        setUser(null);
        return;
      }
      const data = await res.json();
      setUser(data.authenticated ? data.user : null);
    } catch {
      setUser(null);
    }
  };

  useEffect(() => {
    syncSession();
    const onFocus = () => syncSession();
    window.addEventListener('focus', onFocus);
    return () => window.removeEventListener('focus', onFocus);
  }, []);

  const fillDemo = (role: UserRole) => {
    setMode('login');
    setEmail(DEMO_ACCOUNTS[role].email);
    setPassword(DEMO_ACCOUNTS[role].password);
  };

  return (
    <div className="se-auth-shell">
      <header className="se-auth-topbar">
        <span className="se-brand">ShopEase</span>
        {user ? (
          <div className="se-user-pill">
            <span>{user.nama} ({user.role})</span>
            <form method="post" action="/logout">
              <input type="hidden" name="csrf_test_name" value={csrfToken} />
              <button type="submit">Keluar</button>
            </form>
          </div>
        ) : (
          <nav>
            <button type="button" onClick={() => setMode('login')}>Masuk</button>
            <button type="button" onClick={() => setMode('register')}>Daftar</button>
          </nav>
        )}
      </header>

      {mode === 'login' ? (
        <form method="post" action="/login" className="se-auth-card">
          <input type="hidden" name="csrf_test_name" value={csrfToken} />
          <h1>Masuk ke ShopEase</h1>
          <input type="email" name="email" value={email} onChange={(e) => setEmail(e.target.value)} required placeholder="Email" />
          <input type="password" name="password" value={password} onChange={(e) => setPassword(e.target.value)} required placeholder="Password" />
          <label>
            <input type="checkbox" name="remember" checked={remember} onChange={(e) => setRemember(e.target.checked)} /> Ingat saya (30 hari)
          </label>
          <button type="submit">Masuk</button>
          <div className="se-demo-row">
            {(['customer', 'operator', 'admin'] as UserRole[]).map((role) => (
              <button key={role} type="button" onClick={() => fillDemo(role)}>
                {DEMO_ACCOUNTS[role].label}
              </button>
            ))}
          </div>
        </form>
      ) : (
        <form method="post" action="/register" className="se-auth-card">
          <input type="hidden" name="csrf_test_name" value={csrfToken} />
          <h1>Daftar Akun ShopEase</h1>
          <input type="text" name="nama" required placeholder="Nama Lengkap" />
          <input type="email" name="email" required placeholder="Email" />
          <input type="password" name="password" required minLength={8} placeholder="Password (min. 8 karakter)" />
          <input type="password" name="password_confirm" required minLength={8} placeholder="Konfirmasi Password" />
          <input type="text" name="telepon" placeholder="Nomor Telepon (opsional)" />
          <textarea name="alamat" placeholder="Alamat (opsional)" />
          <button type="submit">Daftar</button>
        </form>
      )}
    </div>
  );
};

export default ShopEaseAuth;
