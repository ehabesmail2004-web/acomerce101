import React from 'react';
import { createRoot } from 'react-dom/client';
import Login from './pages/Login';

function App() {
  return (
    <div>
      <Login />
    </div>
  );
}

const root = createRoot(document.getElementById('app'));
root.render(<App />);