import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import api from "../api/axios";

function Dashboard() {
  const [locations, setLocations] = useState([]);

  const [search, setSearch] = useState("");

  const navigate = useNavigate();

  useEffect(() => {
    api
      .get("/locations")
      .then((response) => {
        setLocations(response.data);
      })
      .catch((error) => {
        console.error(error);
      });
  }, []);

  const filteredLocations = locations.filter((location) =>
    location.name.toLowerCase().includes(search.toLowerCase()),
  );

  const handleLogout = async () => {
    try {
      await api.post("/logout");
    } catch (error) {
      console.error(error);
    } finally {
      localStorage.removeItem("token");
      navigate("/login");
    }
  };

  return (
    <div style={{ maxWidth: "1000px", margin: "40px auto", padding: "0 24px" }}>
      <div
        style={{
          display: "flex",
          justifyContent: "space-between",
          alignItems: "center",
          marginBottom: "30px",
        }}
      >
        <h1>Dashboard</h1>

        <button onClick={handleLogout}>Logout</button>
      </div>

      <input
        type="text"
        placeholder="Search location"
        value={search}
        onChange={(e) => setSearch(e.target.value)}
        style={{
          width: "100%",
          maxWidth: "400px",
          padding: "12px",
          marginBottom: "30px",
        }}
      />

      <div
        style={{
          display: "grid",
          gridTemplateColumns: "repeat(2, 1fr)",
          gap: "24px",
        }}
      >
        {filteredLocations.map((location) => {
          const weather = location.weather?.[0];

          return (
            <div
              key={location.id}
              style={{
                padding: "24px",
                border: "1px solid #ddd",
                borderRadius: "10px",
              }}
            >
              <h2>{location.name}</h2>

              <p style={{ fontSize: "32px", fontWeight: "600" }}>
                {weather?.temperature}°C
              </p>

              <p>Humidity: {weather?.humidity}%</p>
              <p>Wind Speed: {weather?.wind_speed} km/h</p>
              <p>Precipitation: {weather?.precipitation} mm</p>
            </div>
          );
        })}
      </div>
    </div>
  );
}

export default Dashboard;
