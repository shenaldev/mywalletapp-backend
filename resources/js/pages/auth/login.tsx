import { Form, usePage } from "@inertiajs/react";
import { Button } from "@/components/ui/button";
import { Label } from "@/components/ui/label";
import { Spinner } from "@/components/ui/spinner";
import AuthLayout from "@/layouts/dashboard/auth_layout";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "@/components/ui/card";
import { FieldGroup } from "@/components/ui/field";
import FormInput from "@/components/elements/form/form-inputs";
import { ErrorAlert } from "@/components/elements/error-alerts";
import { login } from "@/actions/App/Http/Controllers/Auth/LoginController";

export default function Login() {
    const { page } = usePage().props;

    return (
        <AuthLayout title="Login">
            <Card>
                <CardHeader>
                    <CardTitle>Login to your account</CardTitle>
                    <CardDescription>
                        Enter your email below to login to your account
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <Form
                        {...login()}
                        resetOnSuccess={["password"]}
                        method="post"
                        className="flex flex-col gap-6"
                    >
                        {({ processing, errors }) => (
                            <>
                                <FieldGroup>
                                    {page.error && (
                                        <ErrorAlert error={page.error} />
                                    )}
                                    <FormInput
                                        id="email"
                                        type="email"
                                        name="email"
                                        label="Email"
                                        required
                                        autoComplete="email"
                                        placeholder="email@example.com"
                                        error={errors.email}
                                        tabIndex={1}
                                    />
                                    <div className="grid gap-2">
                                        <div className="flex items-center">
                                            <Label htmlFor="password">
                                                Password
                                            </Label>
                                            {/*  <TextLink
                                                href={forgotPassword.index()}
                                                className="ml-auto text-sm"
                                                tabIndex={4}
                                            >
                                                Forgot password?
                                            </TextLink> */}
                                        </div>
                                        <FormInput
                                            id="password"
                                            name="password"
                                            type="password"
                                            required
                                            tabIndex={2}
                                            autoComplete="current-password"
                                            placeholder="Password"
                                        />
                                    </div>
                                    <Button
                                        type="submit"
                                        className="w-full"
                                        tabIndex={3}
                                        disabled={processing}
                                        data-test="login-button"
                                    >
                                        {processing && <Spinner />}
                                        Log in
                                    </Button>
                                </FieldGroup>
                            </>
                        )}
                    </Form>
                </CardContent>
            </Card>
        </AuthLayout>
    );
}
