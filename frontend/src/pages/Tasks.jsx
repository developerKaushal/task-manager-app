import { useState, useEffect } from "react";
import api from "../services/api";
import TaskForm from "../components/TaskForm";
import TaskList from "../components/TaskList";

export default function Tasks() {
  const [tasks, setTasks] = useState([]);

  const loadTasks = async () => {
    const res = await api.get("/tasks");
    setTasks(res.data);
  };

  useEffect(() => {
    loadTasks();
  }, []);

  const create = async (data) => {
    const res = await api.post("/tasks", data);
    setTasks([...tasks, res.data]);
  };

  const toggle = async (task) => {
    const res = await api.put(`/tasks/${task.id}`, { ...task, is_completed: !task.is_completed });
    loadTasks();
  };

  const remove = async (id) => {
    await api.delete(`/tasks/${id}`);
    loadTasks();
  };

  return (
    <>
      <h2>Your Tasks</h2>
      <TaskForm onCreate={create} />
      <TaskList tasks={tasks} onToggle={toggle} onDelete={remove} />
    </>
  );
}
