import { Route, Routes, Navigate } from "react-router-dom";
import { useAuth } from "./context/useAuth.js";
import Login from "./pages/Login.jsx";
import Register from "./pages/Register.jsx";
import AdminPanel from "./pages/AdminPanel";
import "./App.css";

function RutaProtegida({ children, soloDoctor = false }) {
  const { user, loading } = useAuth();

  if (loading) return <p>Cargando...</p>;
  if (!user) return <Navigate to="/login" />;
  if (soloDoctor && user.rol !== "doctor") return <Navigate to="/mis-citas" />;
  return children;
}
function PanelTemporal({ titulo }) {
  const { user, logout } = useAuth();
  return (
    <div>
      <h1>{titulo}</h1>
      <p>
        Bienvenido, <strong>{user?.name}</strong> (Rol: {user?.rol})
      </p>
      <button onClick={logout}>Cerrar Sesión</button>
    </div>
  );
}

function App() {
  return (
    <Routes>
      <Route path="/login" element={<Login />} />
      <Route path="/register" element={<Register />} />
      <Route
        path="/mis-citas"
        element={
          <RutaProtegida>
            <PanelTemporal titulo="Panel del paciente" />
          </RutaProtegida>
        }
      />
      <Route
        path="/admin"
        element={
          <RutaProtegida soloDoctor>
            <AdminPanel />
          </RutaProtegida>
        }
      />

      <Route path="*" element={<Navigate to="/login" />} />
    </Routes>
  );
}

export default App;
