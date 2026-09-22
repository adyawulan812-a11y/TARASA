import { Card, CardBody, CardTitle, Button } from "reactstrap";
import { FaSmile } from "react-icons/fa";

export default function Dashboard() {
  return (
    <div className="p-4">
      <Card className="shadow-sm">
        <CardBody>
          <CardTitle tag="h4" className="mb-3">
            <FaSmile className="me-2 text-warning" />
            Welcome Back!
          </CardTitle>
          <p>
            This is your simple dashboard built with <b>React + Bootstrap</b> using the Laravel Vite setup.
          </p>
          <Button color="primary">Get Started</Button>
        </CardBody>
      </Card>
    </div>
  );
}
