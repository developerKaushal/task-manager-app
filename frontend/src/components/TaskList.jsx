export default function TaskList({ tasks, onToggle, onDelete }) {
  return tasks.map((t) => (
    <div className="task" key={t.id}>
      <b>{t.title}</b>
      <p>{t.description}</p>

      <button onClick={() => onToggle(t)}>{t.is_completed ? "Mark Pending" : "Mark Done"}</button>
      <button onClick={() => onDelete(t.id)} style={{ background: "red" }}>Delete</button>
    </div>
  ));
}
